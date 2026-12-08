<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BootstrapAdmin extends Command
{
    protected $signature = 'admin:bootstrap
        {--username= : Username untuk admin awal}
        {--email= : Email admin awal}
        {--name= : Nama lengkap admin awal}';

    protected $description = 'Buat satu akun admin awal di production dengan password sementara acak';

    public function handle(): int
    {
        if (! app()->environment('production')) {
            $this->error('Command ini hanya boleh dijalankan pada environment production.');

            return self::FAILURE;
        }

        if (User::where('role', 'admin')->exists()) {
            $this->error('Akun admin sudah ada. Command dihentikan tanpa mengubah data.');

            return self::FAILURE;
        }

        $data = [
            'username' => trim((string) ($this->option('username') ?: $this->ask('Username admin'))),
            'email' => strtolower(trim((string) ($this->option('email') ?: $this->ask('Email admin')))),
            'nama_lengkap' => trim((string) ($this->option('name') ?: $this->ask('Nama lengkap admin'))),
        ];

        $validator = Validator::make($data, [
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $passwordSementara = Str::password(24, true, true, false, false);

        $admin = DB::transaction(fn () => User::create([
            ...$validator->validated(),
            'password' => $passwordSementara,
            'wajib_ganti_password' => true,
            'role' => 'admin',
        ]));

        $this->newLine();
        $this->info('Akun admin awal berhasil dibuat. Simpan kredensial ini dan bagikan lewat jalur aman.');
        $this->line('Username: ' . $admin->username);
        $this->line('Password sementara (ditampilkan satu kali): ' . $passwordSementara);
        $this->warn('Password wajib diganti pada login pertama. Jangan simpan output command ke log/deployment transcript.');

        return self::SUCCESS;
    }
}
