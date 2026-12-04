<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements SkipsEmptyRows, ToCollection, WithHeadingRow
{
    public int $importedCount = 0;

    public int $skippedCount = 0;

    public function collection(Collection $rows): void
    {
        DB::transaction(function () use ($rows): void {
            foreach ($rows as $row) {
                $nama = trim((string) ($row['nama'] ?? $row['name'] ?? ''));
                $email = trim((string) ($row['email'] ?? ''));
                $nis = trim((string) ($row['nis'] ?? $row['student_number'] ?? ''));
                $rayon = trim((string) ($row['rayon'] ?? ''));
                $password = trim((string) ($row['password'] ?? ''));

                if ($nama === '' || $email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $this->skippedCount++;

                    continue;
                }

                if (User::query()->where('email', $email)->exists()) {
                    $this->skippedCount++;

                    continue;
                }

                if ($nis !== '' && Student::query()->where('student_number', $nis)->exists()) {
                    $this->skippedCount++;

                    continue;
                }

                $user = User::create([
                    'username' => $nama,
                    'email' => $email,
                    'password' => $password !== '' ? $password : 'password123',
                    'id_role' => 3,
                ]);

                Student::create([
                    'user_id' => $user->id,
                    'name' => $nama,
                    'student_number' => $nis !== '' ? $nis : null,
                    'rayon' => $rayon !== '' ? $rayon : null,
                ]);

                $this->importedCount++;
            }
        });
    }
}
