<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WasteCollectionPoint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $points = WasteCollectionPoint::orderBy('id')->get();
        $password = Hash::make('password');

        // 1 Admin
        User::create([
            'name' => 'Admin Eco Systema',
            'email' => 'admin@ecosystema.test',
            'password' => $password,
            'phone' => '08110000001',
            'role' => 'admin',
            'status' => 'active',
        ]);

        // 3 Staff (masing-masing satu titik)
        $staffData = [
            ['name' => 'Budi Santoso', 'email' => 'staff1@ecosystema.test', 'phone' => '08120000001'],
            ['name' => 'Siti Rahma', 'email' => 'staff2@ecosystema.test', 'phone' => '08120000002'],
            ['name' => 'Andi Wijaya', 'email' => 'staff3@ecosystema.test', 'phone' => '08120000003'],
        ];

        foreach ($staffData as $index => $staff) {
            User::create([
                'name' => $staff['name'],
                'email' => $staff['email'],
                'password' => $password,
                'phone' => $staff['phone'],
                'role' => 'staff',
                'collection_point_id' => $points[$index]->id ?? null,
                'status' => 'active',
            ]);
        }

        // 5 User (UserObserver otomatis membuat eco_wallets dengan koin 0 & saldo 0)
        $users = [
            ['name' => 'Rafka Pratama', 'email' => 'user1@ecosystema.test', 'phone' => '08130000001'],
            ['name' => 'Nadia Putri', 'email' => 'user2@ecosystema.test', 'phone' => '08130000002'],
            ['name' => 'Dimas Saputra', 'email' => 'user3@ecosystema.test', 'phone' => '08130000003'],
            ['name' => 'Ayu Lestari', 'email' => 'user4@ecosystema.test', 'phone' => '08130000004'],
            ['name' => 'Fajar Nugroho', 'email' => 'user5@ecosystema.test', 'phone' => '08130000005'],
        ];

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => $password,
                'phone' => $user['phone'],
                'role' => 'user',
                'status' => 'active',
            ]);
        }
    }
}
