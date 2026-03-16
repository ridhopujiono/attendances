<?php

namespace App\Jobs;

use App\Imports\StudentsImport;
use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportStudentJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * @param array<int, array<string, mixed>> $rows
     */
    public function __construct(private readonly array $rows)
    {
    }

    public function handle(): void
    {
        $import = new StudentsImport();
        $now = now();
        $payload = [];

        // Each queued job receives one chunk and inserts it in one upsert query.
        foreach ($this->rows as $row) {
            $mapped = $import->mapRow($row);

            if ($mapped === null) {
                continue;
            }

            $payload[] = [
                ...$mapped,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($payload === []) {
            return;
        }

        Student::query()->upsert(
            $payload,
            ['fingerprint_id'],
            ['nisn', 'full_name', 'class_room', 'parent_phone', 'is_active', 'updated_at']
        );
    }
}
