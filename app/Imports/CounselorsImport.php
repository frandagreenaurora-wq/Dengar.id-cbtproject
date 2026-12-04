<?php

namespace App\Imports;

use App\Models\Counselor;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CounselorsImport implements SkipsEmptyRows, ToCollection, WithHeadingRow
{
    public int $importedCount = 0;

    public int $skippedCount = 0;

    public function collection(Collection $rows): void
    {
        DB::transaction(function () use ($rows): void {
            foreach ($rows as $row) {
                $nama = trim((string) ($row['nama'] ?? $row['name'] ?? ''));
                $email = trim((string) ($row['email'] ?? ''));
                $nip = trim((string) ($row['nip'] ?? $row['employee_number'] ?? ''));
                $password = trim((string) ($row['password'] ?? ''));

                if ($nama === '' || $email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $this->skippedCount++;

                    continue;
                }

                if (User::query()->where('email', $email)->exists()) {
                    $this->skippedCount++;

                    continue;
                }

                if ($nip !== '' && Counselor::query()->where('nip', $nip)->orWhere('employee_number', $nip)->exists()) {
                    $this->skippedCount++;

                    continue;
                }

                $user = User::create([
                    'username' => $nama,
                    'email' => $email,
                    'password' => $password !== '' ? $password : 'password123',
                    'id_role' => 2,
                ]);

                Counselor::create([
                    'user_id' => $user->id,
                    'name' => $nama,
                    'nip' => $nip !== '' ? $nip : null,
                    'employee_number' => $nip !== '' ? $nip : null,
                ]);

                $this->importedCount++;
            }
        });
    }
}
