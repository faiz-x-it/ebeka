<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\PermissionRole;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'slug' => 'dashboard',
                'nama' => 'Dashboard',
                'deskripsi' => 'Melihat statistik ringkasan sistem',
                'roles' => ['superadmin', 'admin', 'guru', 'siswa'],
            ],
            [
                'slug' => 'users.index',
                'nama' => 'Manajemen User',
                'deskripsi' => 'Tambah, edit, hapus, dan aktivasi user',
                'roles' => ['superadmin', 'admin'],
            ],
            [
                'slug' => 'hakakses.index',
                'nama' => 'Hak Akses Menu',
                'deskripsi' => 'Konfigurasi izin akses fitur (Halaman ini)',
                'roles' => ['superadmin'],
            ],
            [
                'slug' => 'tickets.index',
                'nama' => 'Tiket Konsultasi',
                'deskripsi' => 'Daftar semua permohonan konsultasi',
                'roles' => ['superadmin', 'admin', 'guru', 'siswa'],
            ],
            [
                'slug' => 'layanan.index',
                'nama' => 'Kategori Layanan',
                'deskripsi' => 'Kelola jenis layanan BK (Individual, Karir, dll)',
                'roles' => ['superadmin', 'admin'],
            ],
            [
                'slug' => 'chat.index',
                'nama' => 'Layanan Konsultasi (Chat)',
                'deskripsi' => 'Chat real-time dengan siswa/guru',
                'roles' => ['guru', 'siswa'],
            ],
            [
                'slug' => 'catatan.index',
                'nama' => 'Catatan Konseling',
                'deskripsi' => 'Catatan detail hasil bimbingan siswa',
                'roles' => ['guru'],
            ],
            [
                'slug' => 'pengaturan.index',
                'nama' => 'Pengaturan Lembaga',
                'deskripsi' => 'Informasi sekolah, NPSN, dan sistem',
                'roles' => ['superadmin', 'admin'],
            ],
            [
                'slug' => 'rekap.index',
                'nama' => 'Rekap Laporan',
                'deskripsi' => 'Statistik bulanan, per siswa, dan per kelas',
                'roles' => ['superadmin', 'admin', 'guru'],
            ],
        ];

        foreach ($data as $item) {
            $permission = Permission::updateOrCreate(
                ['slug' => $item['slug']],
                ['nama' => $item['nama'], 'deskripsi' => $item['deskripsi']]
            );

            foreach ($item['roles'] as $role) {
                PermissionRole::firstOrCreate([
                    'permission_id' => $permission->id,
                    'role' => $role
                ]);
            }
        }
    }
}
