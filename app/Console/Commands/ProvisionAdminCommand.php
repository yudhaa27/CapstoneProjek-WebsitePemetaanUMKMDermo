<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;

class ProvisionAdminCommand extends Command
{
    protected $signature = 'admin:provision';

    protected $description = 'Create a new administrator using interactive credentials';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Jalankan perintah ini dari terminal interaktif.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Nama pengelola'));
        $email = strtolower(trim((string) $this->ask('Email pengelola')));
        if (Validator::make(compact('name', 'email'), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255'],
        ])->fails()) {
            $this->error('Nama atau email tidak valid.');

            return self::FAILURE;
        }

        try {
            if (User::whereRaw('LOWER(email) = ?', [$email])->exists()) {
                $this->error('Email sudah terdaftar. Akun yang ada tetap utuh.');

                return self::FAILURE;
            }

            $password = $this->secret('Kata sandi baru (16–72 byte)', false);
            if (! is_string($password) || strlen($password) < 16 || strlen($password) > 72 || str_contains($password, "\0")) {
                $this->error('Kata sandi harus sepanjang 16–72 byte.');

                return self::FAILURE;
            }

            if ($password !== $this->secret('Ulangi kata sandi', false)) {
                $this->error('Konfirmasi kata sandi tidak cocok.');

                return self::FAILURE;
            }

            User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => User::ADMIN_ROLE,
            ]);
        } catch (QueryException) {
            $this->error('Akun tidak dapat dibuat. Periksa koneksi database dan ketersediaan email.');

            return self::FAILURE;
        }

        $this->info('Akun admin dibuat.');

        return self::SUCCESS;
    }
}
