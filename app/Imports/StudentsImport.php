<?php

namespace App\Imports;

use App\Models\Student;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToModel, WithBatchInserts, WithChunkReading, WithHeadingRow
{
    public function model(array $row): ?Student
    {
        $payload = $this->mapRow($row);

        if ($payload === null) {
            return null;
        }

        return new Student($payload);
    }

    /**
     * Reusable row normalizer used by queued jobs.
     */
    public function mapRow(array $row): ?array
    {
        $fingerprintId = $this->normalizeString($row['fingerprint_id'] ?? null);
        $fullName = $this->normalizeString($row['full_name'] ?? null);

        if ($fingerprintId === null || $fullName === null) {
            return null;
        }

        return [
            'fingerprint_id' => $fingerprintId,
            'nisn' => $this->normalizeNullableString($row['nisn'] ?? null),
            'full_name' => $fullName,
            'class_room' => $this->normalizeString($row['class_room'] ?? null) ?? '-',
            'parent_phone' => $this->normalizeString($row['parent_phone'] ?? null) ?? '-',
            'is_active' => $this->normalizeBoolean($row['is_active'] ?? true),
        ];
    }

    public function headingRow(): int
    {
        return 1;
    }

    public function batchSize(): int
    {
        return 500;
    }

    public function chunkSize(): int
    {
        return 500;
    }

    private function normalizeString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = trim((string) $value);

        return $normalized === '' ? null : $normalized;
    }

    private function normalizeNullableString(mixed $value): ?string
    {
        $normalized = $this->normalizeString($value);

        return $normalized === null ? null : Str::upper($normalized);
    }

    private function normalizeBoolean(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        $normalized = Str::lower(trim((string) $value));

        return in_array($normalized, ['1', 'true', 'yes', 'aktif', 'active'], true);
    }
}
