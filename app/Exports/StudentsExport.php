<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private readonly Collection $students)
    {
    }

    public function collection(): Collection
    {
        return $this->students;
    }

    public function headings(): array
    {
        return [
            'fingerprint_id',
            'nisn',
            'full_name',
            'class_room',
            'parent_phone',
            'is_active',
            'created_at',
            'updated_at',
        ];
    }

    public function map($student): array
    {
        return [
            $student->fingerprint_id,
            $student->nisn,
            $student->full_name,
            $student->class_room,
            $student->parent_phone,
            $student->is_active ? 1 : 0,
            optional($student->created_at)?->toDateTimeString(),
            optional($student->updated_at)?->toDateTimeString(),
        ];
    }
}
