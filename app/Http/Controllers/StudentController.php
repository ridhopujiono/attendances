<?php

namespace App\Http\Controllers;

use App\Exports\StudentsExport;
use App\Exports\StudentsTemplateExport;
use App\Jobs\ImportStudentJob;
use App\Models\Student;
use Illuminate\Bus\Batch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = $this->buildIndexQuery($request)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $classRooms = Student::query()
            ->select('class_room')
            ->distinct()
            ->orderBy('class_room')
            ->pluck('class_room');

        return view('students.index', [
            'students' => $students,
            'classRooms' => $classRooms,
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fingerprint_id' => ['required', 'string', 'max:100', 'unique:students,fingerprint_id'],
            'nisn' => ['nullable', 'string', 'max:50', 'unique:students,nisn'],
            'full_name' => ['required', 'string', 'max:255'],
            'class_room' => ['required', 'string', 'max:100'],
            'parent_phone' => ['required', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Student::query()->create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'fingerprint_id' => [
                'required',
                'string',
                'max:100',
                Rule::unique('students', 'fingerprint_id')->ignore($student->id),
            ],
            'nisn' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('students', 'nisn')->ignore($student->id),
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'class_room' => ['required', 'string', 'max:100'],
            'parent_phone' => ['required', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $students = $this->buildIndexQuery($request)
            ->orderBy('full_name')
            ->get();

        return Excel::download(
            new StudentsExport($students),
            'students-export-'.now()->format('Ymd_His').'.xlsx'
        );
    }

    public function downloadTemplate()
    {
        return Excel::download(
            new StudentsTemplateExport(),
            'students-import-template.xlsx'
        );
    }

    public function import(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $path = $request->file('file')->store('imports/students');

        try {
            $rows = $this->extractRowsFromExcel(Storage::path($path));
        } catch (Throwable $exception) {
            Storage::delete($path);

            return response()->json([
                'message' => 'Berkas Excel tidak dapat dibaca.',
                'error' => $exception->getMessage(),
            ], 422);
        }

        Storage::delete($path);

        if ($rows === []) {
            return response()->json([
                'message' => 'Tidak ada baris valid pada berkas yang diunggah.',
            ], 422);
        }

        $jobs = collect(array_chunk($rows, 500))
            ->map(fn (array $chunk) => new ImportStudentJob($chunk))
            ->all();

        /**
         * Bus::batch dispatches chunked jobs and gives one batch ID.
         * Frontend polls this ID to update the progress bar in real time.
         */
        $batch = Bus::batch($jobs)
            ->name('Student Import '.now()->format('Y-m-d H:i:s'))
            ->allowFailures()
            ->dispatch();

        return response()->json([
            'message' => 'Batch impor berhasil dijalankan.',
            'batch_id' => $batch->id,
        ], 202);
    }

    public function batchProgress(string $id): JsonResponse
    {
        $batch = Bus::findBatch($id);

        if (! $batch instanceof Batch) {
            return response()->json([
                'message' => 'Batch tidak ditemukan.',
            ], 404);
        }

        $errors = [];

        if ($batch->failedJobs > 0 && $batch->failedJobIds !== []) {
            $errors = DB::table('failed_jobs')
                ->whereIn('uuid', $batch->failedJobIds)
                ->latest('id')
                ->limit(3)
                ->pluck('exception')
                ->map(fn (string $exception) => Str::limit($exception, 400))
                ->values()
                ->all();
        }

        return response()->json([
            'id' => $batch->id,
            'name' => $batch->name,
            'total_jobs' => $batch->totalJobs,
            'pending_jobs' => $batch->pendingJobs,
            'processed_jobs' => $batch->processedJobs(),
            'failed_jobs' => $batch->failedJobs,
            'progress' => $batch->progress(),
            'finished' => $batch->finished(),
            'cancelled' => $batch->cancelled(),
            'errors' => $errors,
        ]);
    }

    private function buildIndexQuery(Request $request): Builder
    {
        $query = Student::query();

        $search = trim((string) $request->query('search', ''));
        $classRoom = trim((string) $request->query('class_room', ''));
        $isActive = $request->query('is_active');

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $builder
                    ->where('full_name', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        if ($classRoom !== '') {
            $query->where('class_room', $classRoom);
        }

        if ($isActive !== null && in_array((string) $isActive, ['0', '1'], true)) {
            $query->where('is_active', (int) $isActive);
        }

        return $query;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function extractRowsFromExcel(string $absolutePath): array
    {
        $spreadsheet = IOFactory::load($absolutePath);
        $sheetRows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);

        if ($sheetRows === []) {
            return [];
        }

        $headers = array_map(
            fn (mixed $heading): string => $this->normalizeHeading((string) $heading),
            $sheetRows[0]
        );

        $supportedHeaders = [
            'fingerprint_id',
            'nisn',
            'full_name',
            'class_room',
            'parent_phone',
            'is_active',
        ];

        $rows = [];

        foreach (array_slice($sheetRows, 1) as $sheetRow) {
            $mapped = [];

            foreach ($headers as $index => $header) {
                if ($header === '' || ! in_array($header, $supportedHeaders, true)) {
                    continue;
                }

                $mapped[$header] = $sheetRow[$index] ?? null;
            }

            if ($this->isRowEmpty($mapped)) {
                continue;
            }

            $rows[] = $mapped;
        }

        return $rows;
    }

    private function normalizeHeading(string $heading): string
    {
        $normalized = Str::of($heading)
            ->replace("\u{FEFF}", '')
            ->trim()
            ->snake()
            ->toString();

        return match ($normalized) {
            'fingerprint', 'fingerprintid' => 'fingerprint_id',
            'name', 'student_name' => 'full_name',
            'kelas' => 'class_room',
            'phone', 'parent_phone_number' => 'parent_phone',
            'active', 'status' => 'is_active',
            default => $normalized,
        };
    }

    /**
     * @param array<string, mixed> $row
     */
    private function isRowEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }
}
