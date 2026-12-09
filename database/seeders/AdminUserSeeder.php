<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Str::password(12);

        User::updateOrCreate(
            ['email' => 'admin@kontau.example'],
            ['name' => 'Admin Kontau', 'password' => Hash::make($password)]
        );

        $this->command?->warn('Admin: admin@kontau.example  Sandi: ' . $password . '  (simpan, tidak ditampilkan lagi)');
    }
}
