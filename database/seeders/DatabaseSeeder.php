<?php

namespace Database\Seeders;

use App\Models\Tugas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create([
            'nama'     => 'samsul',
            'email'    => 'samsul@example.com',
            'jabatan'  => 'Admin',
            'password' => Hash::make('12345678'),
            'is_tugas' => false,
        ]);

        $karyawan1 = User::create([
            'nama'     => 'huda',
            'email'    => 'huda@example.com',
            'jabatan'  => 'Karyawan',
            'password' => Hash::make('12345678'),
            'is_tugas' => false,
        ]);

        $karyawan2 = User::create([
            'nama'     => 'samsul huda',
            'email'    => 'samsulhuda@example.com',
            'jabatan'  => 'Karyawan',
            'password' => Hash::make('12345678'),
            'is_tugas' => false,
        ]);

        // Tugas untuk karyawan 1
        Tugas::create([
            'judul'     => 'Desain UI/UX Halaman Dashboard',
            'deskripsi' => 'Membuat wireframe dan mockup visual modern untuk modul laporan.',
            'user_id'   => $karyawan1->id,
            'tgl_mulai' => Carbon::now()->subDays(2),
            'deadline'  => Carbon::now()->addHours(12),
            'prioritas' => 'Tinggi',
            'status'    => 'Sedang Dikerjakan',
        ]);

        Tugas::create([
            'judul'     => 'Integrasi API Database Gudang',
            'deskripsi' => 'Menghubungkan sistem manajemen tugas dengan database e-gudang.',
            'user_id'   => $karyawan1->id,
            'tgl_mulai' => Carbon::now()->subDays(5),
            'deadline'  => Carbon::now()->subDays(1),
            'prioritas' => 'Sedang',
            'status'    => 'Revisi',
        ]);

        // Tugas untuk karyawan 2
        Tugas::create([
            'judul'     => 'Pengujian Modul Autentikasi',
            'deskripsi' => 'Melakukan testing alur login, logout, dan proteksi middleware.',
            'user_id'   => $karyawan2->id,
            'tgl_mulai' => Carbon::now()->subDays(3),
            'deadline'  => Carbon::now()->subDays(1),
            'prioritas' => 'Rendah',
            'status'    => 'Selesai',
        ]);

        // Trigger otomatisasi is_tugas pada user
        $karyawan1->updateStatusIsTugas();
        $karyawan2->updateStatusIsTugas();
    }
}
