<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class UsersImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    private int $importedCount = 0;

    // Normalisasi header Indonesia/Inggris agar lebih fleksibel saat upload Excel
    public function prepareForValidation(array $data, int $index): array
    {
        $status = strtolower(trim((string) ($data['status'] ?? 'active')));

        return [
            'nama' => trim((string) ($data['nama'] ?? $data['name'] ?? '')),
            'email' => strtolower(trim((string) ($data['email'] ?? ''))),
            'telepon' => isset($data['telepon']) || isset($data['phone'])
                ? trim((string) ($data['telepon'] ?? $data['phone']))
                : null,
            'password' => isset($data['password']) && trim((string) $data['password']) !== ''
                ? (string) $data['password']
                : null,
            'status' => $status !== '' ? $status : 'active',
        ];
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:6'],
            'status' => ['required', 'in:active,suspended'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nama.required' => 'Kolom nama wajib diisi.',
            'email.required' => 'Kolom email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email :input sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
            'status.in' => 'Status harus bernilai active atau suspended.',
        ];
    }

    // Membuat akun user baru (UserObserver otomatis membuatkan EcoWallet)
    public function model(array $row): User
    {
        $this->importedCount++;

        return new User([
            'name' => $row['nama'],
            'email' => $row['email'],
            'phone' => $row['telepon'] ?: null,
            'password' => Hash::make($row['password'] ?? 'password'),
            'role' => 'user',
            'status' => $row['status'],
        ]);
    }

    public function getImportedCount(): int
    {
        return $this->importedCount;
    }
}
