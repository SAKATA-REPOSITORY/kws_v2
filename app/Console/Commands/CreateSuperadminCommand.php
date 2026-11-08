<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateSuperadminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'kws:superadmin 
                            {--email=superadmin@kws.id : Alamat email Superadmin}
                            {--password=PasswordKWS1920! : Kata sandi akun Superadmin}
                            {--name=Superadmin KWS : Nama lengkap Superadmin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat atau memperbarui akun Superadmin KWS';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = (string) $this->option('email');
        $password = (string) $this->option('password');
        $name = (string) $this->option('name');

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => UserRole::Superadmin,
                'email_verified_at' => now(),
            ]
        );

        $this->info('✅ Akun Superadmin berhasil dibuat/diperbarui!');
        $this->table(
            ['ID', 'Nama', 'Email', 'Role', 'Status'],
            [
                [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->role->value,
                    'Aktif (Terverifikasi)',
                ],
            ]
        );

        return self::SUCCESS;
    }
}
