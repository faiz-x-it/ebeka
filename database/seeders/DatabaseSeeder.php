<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelas;
use App\Models\LayananKonseling;
use App\Models\Ticket;
use App\Models\ChatMessage;
use App\Models\CatatanKonseling;
use App\Models\PengaturanLembaga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== USERS =====
        $superadmin = User::updateOrCreate(
            ['email' => 'superadmin@ebk.test'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('password123'),
                'role'     => 'superadmin',
                'nis_nip'  => 'SA001',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@ebk.test'],
            [
                'name'     => 'Ahmad Fauzi',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
                'nis_nip'  => 'ADM001',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $guru1 = User::updateOrCreate(
            ['email' => 'hendra@ebk.test'],
            [
                'name'           => 'Hendra Kurniawan, S.Pd',
                'password'       => Hash::make('password123'),
                'role'           => 'guru',
                'nis_nip'        => '198801012015',
                'spesialisasi'   => 'Konseling Individual & Karir',
                'jam_konsultasi' => '08.00 – 15.00 WIB',
                'pendidikan'     => 'S1 Bimbingan Konseling',
                'no_hp'          => '+62 812-3456-7890',
                'is_active'      => true,
                'email_verified_at' => now(),
            ]
        );

        $guru2 = User::updateOrCreate(
            ['email' => 'ratna@ebk.test'],
            [
                'name'           => 'Ratna Dewi, S.Psi',
                'password'       => Hash::make('password123'),
                'role'           => 'guru',
                'nis_nip'        => '199203052017',
                'spesialisasi'   => 'Konseling Kelompok & Akademik',
                'jam_konsultasi' => '08.00 – 14.00 WIB',
                'pendidikan'     => 'S2 Psikologi Pendidikan',
                'no_hp'          => '+62 813-9876-5432',
                'is_active'      => true,
                'email_verified_at' => now(),
            ]
        );

        // ===== KELAS =====
        $k1 = Kelas::updateOrCreate(['name' => 'XI IPA 2'], ['guru_id' => $guru1->id]);
        $k2 = Kelas::updateOrCreate(['name' => 'XI IPA 1'], ['guru_id' => $guru2->id]);
        $k3 = Kelas::updateOrCreate(['name' => 'X IPS 2'], ['guru_id' => $guru1->id]);
        $k4 = Kelas::updateOrCreate(['name' => 'XII IPA 1'], ['guru_id' => $guru2->id]);
        $k5 = Kelas::updateOrCreate(['name' => 'X IPA 1'], ['guru_id' => $guru1->id]);

        $siswa1 = User::updateOrCreate(
            ['email' => 'rafi@ebk.test'],
            [
                'name'     => 'Rafi Ahmad',
                'password' => Hash::make('password123'),
                'role'     => 'siswa',
                'nis_nip'  => '2024003',
                'kelas_id' => $k1->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $siswa2 = User::updateOrCreate(
            ['email' => 'siti@ebk.test'],
            [
                'name'     => 'Siti Rahayu',
                'password' => Hash::make('password123'),
                'role'     => 'siswa',
                'nis_nip'  => '2024001',
                'kelas_id' => $k2->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $siswa3 = User::updateOrCreate(
            ['email' => 'budi@ebk.test'],
            [
                'name'     => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role'     => 'siswa',
                'nis_nip'  => '2024002',
                'kelas_id' => $k3->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'dewi@ebk.test'],
            [
                'name'     => 'Dewi Susanti',
                'password' => Hash::make('password123'),
                'role'     => 'siswa',
                'nis_nip'  => '2024004',
                'kelas_id' => $k4->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'andi@ebk.test'],
            [
                'name'     => 'Andi Rizky',
                'password' => Hash::make('password123'),
                'role'     => 'siswa',
                'nis_nip'  => '2024005',
                'kelas_id' => $k5->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // ===== LAYANAN KONSELING =====
        $layanan = [
            ['nama' => 'Konseling Individual',  'deskripsi' => 'Layanan konseling satu-satu antara siswa dan guru BK', 'icon' => 'fa-user', 'warna' => '#0d7c66', 'jenis' => 'pribadi', 'allow_anonymous' => true],
            ['nama' => 'Konseling Kelompok',    'deskripsi' => 'Layanan konseling yang melibatkan beberapa siswa sekaligus', 'icon' => 'fa-users', 'warna' => '#c8923a', 'jenis' => 'kelompok', 'max_anggota' => 10],
            ['nama' => 'Konseling Karir',       'deskripsi' => 'Bimbingan untuk perencanaan karir dan pemilihan jurusan', 'icon' => 'fa-graduation-cap', 'warna' => '#3d5454', 'jenis' => 'pribadi'],
            ['nama' => 'Konseling Akademik',    'deskripsi' => 'Bimbingan masalah belajar, nilai, dan kesulitan akademik', 'icon' => 'fa-book-open', 'warna' => '#7c5cbf', 'jenis' => 'pribadi'],
            ['nama' => 'Konseling Pribadi',     'deskripsi' => 'Masalah pribadi, keluarga, dan sosial-emosional', 'icon' => 'fa-heart', 'warna' => '#c0392b', 'jenis' => 'pribadi', 'allow_anonymous' => true],
            ['nama' => 'Curhat Rahasia',        'deskripsi' => 'Layanan untuk mencurahkan isi hati secara anonim kepada Guru BK', 'icon' => 'fa-user-secret', 'warna' => '#2c3e50', 'jenis' => 'pribadi', 'allow_anonymous' => true],
        ];

        $createdLayanan = [];
        foreach ($layanan as $l) {
            $createdLayanan[] = LayananKonseling::updateOrCreate(['nama' => $l['nama']], $l + ['is_active' => true]);
        }

        // ===== TICKETS (Optional: only if empty) =====
        if (Ticket::count() === 0) {
            $t1 = Ticket::create([
                'kode'       => 'TK-2026-001',
                'siswa_id'   => $siswa1->id,
                'guru_id'    => $guru1->id,
                'layanan_id' => $createdLayanan[0]->id,
                'judul'      => 'Masalah Kepercayaan Diri di Kelas',
                'deskripsi'  => 'Saya merasa tidak percaya diri saat presentasi di depan kelas.',
                'status'     => 'diproses',
            ]);
            $t1->members()->attach($siswa1->id);

            $t2 = Ticket::create([
                'kode'       => 'TK-2026-002',
                'siswa_id'   => $siswa1->id,
                'guru_id'    => $guru2->id,
                'layanan_id' => $createdLayanan[2]->id,
                'judul'      => 'Bingung Memilih Jurusan Kuliah',
                'deskripsi'  => 'Saya masih bingung ingin melanjutkan ke jurusan apa.',
                'status'     => 'menunggu',
            ]);
            $t2->members()->attach($siswa1->id);
        }

        // ===== PENGATURAN LEMBAGA =====
        $settings = [
            'nama_sekolah'       => 'SMA Negeri 1 Contoh',
            'npsn'               => '12345678',
            'alamat'             => 'Jl. Pendidikan No. 1, Kota Contoh, Jawa Timur',
            'no_telepon'         => '(0341) 123456',
            'email_sekolah'      => 'info@sman1contoh.sch.id',
            'kepala_sekolah'     => 'Drs. Agus Suprianto, M.Pd',
            'tahun_ajaran'       => '2025/2026',
            'semester'           => 'Semester Genap',
            'mode_rahasia'       => '1',
            'notifikasi_email'   => '1',
            'chat_realtime'      => '1',
        ];

        foreach ($settings as $key => $value) {
            PengaturanLembaga::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if (class_exists(AsesmenSeeder::class)) {
            $this->call(AsesmenSeeder::class);
        }
    }
}
