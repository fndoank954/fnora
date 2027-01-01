<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminAccount extends Command
{
    protected $signature = 'fnaro:create-admin';

    protected $description = 'Membuat satu akun Admin utama FNARO';

    public function handle(): int
    {
        // Cegah pembuatan Admin kedua
        if (User::where('role', 'admin')->exists()) {
            $this->error('Akun Admin sudah tersedia. Admin kedua tidak dapat dibuat.');

            return self::FAILURE;
        }

        $name = $this->ask('Nama Admin');
        $username = strtolower($this->ask('Username Admin'));
        $email = strtolower($this->ask('Email Admin'));
        $password = $this->secret('Password Admin');

        if (!$name || !$username || !$email || !$password) {
            $this->error('Semua data wajib diisi.');

            return self::FAILURE;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');

            return self::FAILURE;
        }

        if (strlen($password) < 12) {
            $this->error('Password Admin minimal 12 karakter.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Email sudah digunakan akun lain.');

            return self::FAILURE;
        }

        if (User::where('username', $username)->exists()) {
            $this->error('Username sudah digunakan akun lain.');

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->info('Akun Admin utama FNARO berhasil dibuat.');

        return self::SUCCESS;
    }
}
