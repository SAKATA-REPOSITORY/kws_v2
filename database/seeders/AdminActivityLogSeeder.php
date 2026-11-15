<?php

namespace Database\Seeders;

use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superadmin = User::where('role', 'superadmin')->first() ?? User::first();

        $sampleLogs = [
            [
                'action' => 'Login Otoritas',
                'description' => 'Superadmin berhasil melakukan autentikasi masuk ke CMS Otoritas KWS dari sesi resmi terverifikasi.',
                'ip_address' => '182.10.168.78',
                'public_ip' => '182.10.168.78',
                'location' => 'Tasikmalaya, Jawa Barat, Indonesia',
                'city' => 'Tasikmalaya',
                'region' => 'Jawa Barat',
                'country' => 'Indonesia',
                'isp' => 'PT Telekomunikasi Selular Indonesia',
                'latitude' => -7.2842,
                'longitude' => 108.1562,
                'accuracy' => '98% (GPS Presisi Tinggi: ±12m)',
                'browser' => 'Google Chrome 131',
                'os' => 'Windows 11',
                'device' => 'Desktop',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                'status' => 'success',
                'created_at' => now()->subMinutes(6),
            ],
            [
                'action' => 'Tindak Lanjut Tiket',
                'description' => 'Superadmin meninjau laporan pengaduan aksesibilitas wargi dan memperbarui catatan tindak lanjut.',
                'ip_address' => '182.10.168.78',
                'public_ip' => '182.10.168.78',
                'location' => 'Tasikmalaya, Jawa Barat, Indonesia',
                'city' => 'Tasikmalaya',
                'region' => 'Jawa Barat',
                'country' => 'Indonesia',
                'isp' => 'PT Telekomunikasi Selular Indonesia',
                'latitude' => -7.2842,
                'longitude' => 108.1562,
                'accuracy' => '92% (Triangulasi ISP Telkomsel)',
                'browser' => 'Google Chrome 131',
                'os' => 'Windows 11',
                'device' => 'Desktop',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                'status' => 'success',
                'created_at' => now()->subHours(1)->subMinutes(14),
            ],
            [
                'action' => 'Pembaruan Konten CMS',
                'description' => 'Superadmin memperbarui konfigurasi tata letak dan teks halaman utama Silsilah Kasukapuraan.',
                'ip_address' => '180.252.164.21',
                'public_ip' => '180.252.164.21',
                'location' => 'Bandung, Jawa Barat, Indonesia',
                'city' => 'Bandung',
                'region' => 'Jawa Barat',
                'country' => 'Indonesia',
                'isp' => 'PT Telkom Indonesia',
                'latitude' => -6.9175,
                'longitude' => 107.6191,
                'accuracy' => '90% (Triangulasi ISP IndiHome)',
                'browser' => 'Apple Safari 17',
                'os' => 'macOS Sonoma',
                'device' => 'Desktop',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.4 Safari/605.1.15',
                'status' => 'success',
                'created_at' => now()->subHours(4)->subMinutes(30),
            ],
            [
                'action' => 'Verifikasi Berkas Galeri',
                'description' => 'Superadmin menyetujui publikasi arsip foto naskah kuno piagam 1920 ke galeri publik.',
                'ip_address' => '114.122.204.18',
                'public_ip' => '114.122.204.18',
                'location' => 'Jakarta Selatan, DKI Jakarta, Indonesia',
                'city' => 'Jakarta Selatan',
                'region' => 'DKI Jakarta',
                'country' => 'Indonesia',
                'isp' => 'PT Telekomunikasi Selular Indonesia',
                'latitude' => -6.2615,
                'longitude' => 106.8106,
                'accuracy' => '95% (GPS Perangkat Seluler)',
                'browser' => 'Google Chrome Mobile',
                'os' => 'Android 14',
                'device' => 'Ponsel (Mobile)',
                'user_agent' => 'Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.6778.39 Mobile Safari/537.36',
                'status' => 'success',
                'created_at' => now()->subDay()->subHours(2),
            ],
            [
                'action' => 'Pembaruan Kata Sandi',
                'description' => 'Superadmin melakukan rotasi kata sandi akun otoritas demi kepatuhan standar keamanan sistem.',
                'ip_address' => '182.10.168.78',
                'public_ip' => '182.10.168.78',
                'location' => 'Tasikmalaya, Jawa Barat, Indonesia',
                'city' => 'Tasikmalaya',
                'region' => 'Jawa Barat',
                'country' => 'Indonesia',
                'isp' => 'PT Telekomunikasi Selular Indonesia',
                'latitude' => -7.2842,
                'longitude' => 108.1562,
                'accuracy' => '98% (GPS Presisi Tinggi: ±15m)',
                'browser' => 'Google Chrome 131',
                'os' => 'Windows 11',
                'device' => 'Desktop',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                'status' => 'warning',
                'created_at' => now()->subDays(2)->subHours(5),
            ],
            [
                'action' => 'Pembaruan Profil',
                'description' => 'Superadmin memperbarui informasi kontak resmi dan profil pengurus otoritas.',
                'ip_address' => '182.10.168.78',
                'public_ip' => '182.10.168.78',
                'location' => 'Tasikmalaya, Jawa Barat, Indonesia',
                'city' => 'Tasikmalaya',
                'region' => 'Jawa Barat',
                'country' => 'Indonesia',
                'isp' => 'PT Telekomunikasi Selular Indonesia',
                'latitude' => -7.2842,
                'longitude' => 108.1562,
                'accuracy' => '92% (Triangulasi ISP Telkomsel)',
                'browser' => 'Google Chrome 131',
                'os' => 'Windows 11',
                'device' => 'Desktop',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                'status' => 'success',
                'created_at' => now()->subDays(3)->subHours(1),
            ],
        ];

        // Kosongkan log lama agar tidak ada data placeholder palsu lagi
        AdminActivityLog::truncate();

        foreach ($sampleLogs as $data) {
            AdminActivityLog::create(array_merge($data, [
                'user_id' => $superadmin?->id,
                'admin_name' => $superadmin?->name ?? 'Superadmin KWS',
                'admin_email' => $superadmin?->email ?? 'superadmin@kws.id',
                'updated_at' => $data['created_at'],
            ]));
        }
    }
}
