<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LayananKonseling;
use App\Models\Ticket;
use App\Models\ChatMessage;
use App\Models\CatatanKonseling;
use App\Models\PengaturanLembaga;
use App\Models\Kelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== USERS =====
        $superadmin = User::create([
            'name'     => 'Super Admin',
            'email'    => 'superadmin@ebk.test',
            'password' => Hash::make('password123'),
            'role'     => 'superadmin',
            'nis_nip'  => 'SA001',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $admin = User::create([
            'name'     => 'Ahmad Fauzi',
            'email'    => 'admin@ebk.test',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
            'nis_nip'  => 'ADM001',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $guru1 = User::create([
            'name'           => 'Hendra Kurniawan, S.Pd',
            'email'          => 'hendra@ebk.test',
            'password'       => Hash::make('password123'),
            'role'           => 'guru',
            'nis_nip'        => '198801012015',
            'spesialisasi'   => 'Konseling Individual & Karir',
            'jam_konsultasi' => '08.00 – 15.00 WIB',
            'pendidikan'     => 'S1 Bimbingan Konseling',
            'no_hp'          => '+62 812-3456-7890',
            'is_active'      => true,
            'email_verified_at' => now(),
        ]);

        $guru2 = User::create([
            'name'           => 'Ratna Dewi, S.Psi',
            'email'          => 'ratna@ebk.test',
            'password'       => Hash::make('password123'),
            'role'           => 'guru',
            'nis_nip'        => '199203052017',
            'spesialisasi'   => 'Konseling Kelompok & Akademik',
            'jam_konsultasi' => '08.00 – 14.00 WIB',
            'pendidikan'     => 'S2 Psikologi Pendidikan',
            'no_hp'          => '+62 813-9876-5432',
            'is_active'      => true,
            'email_verified_at' => now(),
        ]);

        // ===== KELAS =====
        $kelas1 = Kelas::create([
            'name'    => 'XI IPA 1',
            'guru_id' => $guru1->id,
        ]);

        $kelas2 = Kelas::create([
            'name'    => 'XI IPA 2',
            'guru_id' => $guru2->id,
        ]);

        $kelas3 = Kelas::create([
            'name'    => 'X IPS 2',
            'guru_id' => $guru2->id,
        ]);

        $siswa1 = User::create([
            'name'     => 'Rafi Ahmad',
            'email'    => 'rafi@ebk.test',
            'password' => Hash::make('password123'),
            'role'     => 'siswa',
            'nis_nip'  => '2024003',
            'kelas_id' => $kelas2->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $siswa2 = User::create([
            'name'     => 'Siti Rahayu',
            'email'    => 'siti@ebk.test',
            'password' => Hash::make('password123'),
            'role'     => 'siswa',
            'nis_nip'  => '2024001',
            'kelas_id' => $kelas1->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $siswa3 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@ebk.test',
            'password' => Hash::make('password123'),
            'role'     => 'siswa',
            'nis_nip'  => '2024002',
            'kelas_id' => $kelas3->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name'     => 'Dewi Susanti',
            'email'    => 'dewi@ebk.test',
            'password' => Hash::make('password123'),
            'role'     => 'siswa',
            'nis_nip'  => '2024004',
            'kelas_id' => $kelas1->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name'     => 'Andi Rizky',
            'email'    => 'andi@ebk.test',
            'password' => Hash::make('password123'),
            'role'     => 'siswa',
            'nis_nip'  => '2024005',
            'kelas_id' => $kelas1->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // ===== LAYANAN KONSELING =====
        $layanan = [
            ['nama' => 'Konseling Individual',  'deskripsi' => 'Layanan konseling satu-satu antara siswa dan guru BK',              'icon' => 'fa-user',          'warna' => '#0d7c66'],
            ['nama' => 'Konseling Kelompok',    'deskripsi' => 'Layanan konseling yang melibatkan beberapa siswa sekaligus',        'icon' => 'fa-users',         'warna' => '#c8923a'],
            ['nama' => 'Konseling Karir',       'deskripsi' => 'Bimbingan untuk perencanaan karir dan pemilihan jurusan',          'icon' => 'fa-graduation-cap', 'warna' => '#3d5454'],
            ['nama' => 'Konseling Akademik',    'deskripsi' => 'Bimbingan masalah belajar, nilai, dan kesulitan akademik',         'icon' => 'fa-book-open',     'warna' => '#7c5cbf'],
            ['nama' => 'Konseling Pribadi',     'deskripsi' => 'Masalah pribadi, keluarga, dan sosial-emosional',                  'icon' => 'fa-heart',         'warna' => '#c0392b'],
        ];

        $createdLayanan = [];
        foreach ($layanan as $l) {
            $createdLayanan[] = LayananKonseling::create($l + ['is_active' => true]);
        }

        // ===== TICKETS =====
        $t1 = Ticket::create([
            'kode'       => 'TK-2026-001',
            'siswa_id'   => $siswa1->id,
            'guru_id'    => $guru1->id,
            'layanan_id' => $createdLayanan[0]->id,
            'judul'      => 'Masalah Kepercayaan Diri di Kelas',
            'deskripsi'  => 'Saya merasa tidak percaya diri saat presentasi di depan kelas dan sering menghindari situasi tersebut. Rasa cemas ini sudah berlangsung sejak kelas X.',
            'status'     => 'diproses',
        ]);

        $t2 = Ticket::create([
            'kode'       => 'TK-2026-002',
            'siswa_id'   => $siswa1->id,
            'guru_id'    => $guru2->id,
            'layanan_id' => $createdLayanan[2]->id,
            'judul'      => 'Bingung Memilih Jurusan Kuliah',
            'deskripsi'  => 'Saya masih bingung ingin melanjutkan ke jurusan apa, antara teknik informatika atau bisnis manajemen.',
            'status'     => 'menunggu',
        ]);

        $t3 = Ticket::create([
            'kode'       => 'TK-2026-003',
            'siswa_id'   => $siswa2->id,
            'guru_id'    => $guru1->id,
            'layanan_id' => $createdLayanan[0]->id,
            'judul'      => 'Konflik dengan Teman Sekelas',
            'deskripsi'  => 'Saya dan teman saya sempat berselisih paham terkait tugas kelompok dan hubungan kami menjadi renggang.',
            'status'     => 'selesai',
            'kesimpulan_akhir' => 'Mediasi virtual telah dilakukan. Siswa sudah mampu berkomunikasi kembali dengan temannya secara asertif.',
        ]);

        $t4 = Ticket::create([
            'kode'       => 'TK-2026-004',
            'siswa_id'   => $siswa3->id,
            'guru_id'    => $guru2->id,
            'layanan_id' => $createdLayanan[3]->id,
            'judul'      => 'Kesulitan Belajar Matematika',
            'deskripsi'  => 'Nilai matematika saya terus menurun dan saya tidak mengerti cara memahami materi dengan baik.',
            'status'     => 'menunggu',
        ]);

        Ticket::create([
            'kode'       => 'TK-2026-005',
            'siswa_id'   => $siswa1->id,
            'guru_id'    => $guru1->id,
            'layanan_id' => $createdLayanan[4]->id,
            'judul'      => 'Tekanan dari Orang Tua',
            'deskripsi'  => 'Orang tua saya selalu membandingkan saya dengan kakak yang berprestasi, membuat saya stres.',
            'status'     => 'selesai',
            'kesimpulan_akhir' => 'Siswa dibantu untuk membangun komunikasi yang lebih terbuka dengan orang tua.',
        ]);

        // ===== CHAT MESSAGES =====
        $messages = [
            ['ticket_id' => $t1->id, 'sender_id' => $siswa1->id, 'pesan' => 'Selamat pagi Pak Hendra. Saya ingin berkonsultasi tentang masalah yang sudah lama saya simpan.', 'dibaca' => true],
            ['ticket_id' => $t1->id, 'sender_id' => $guru1->id,  'pesan' => 'Selamat pagi Rafi. Tentu, silakan ceritakan. Apapun yang kamu sampaikan di sini akan saya jaga kerahasiaannya. 😊', 'dibaca' => true],
            ['ticket_id' => $t1->id, 'sender_id' => $siswa1->id, 'pesan' => 'Saya sering merasa cemas berlebihan saat ada presentasi di kelas. Bahkan beberapa hari sebelumnya sudah tidak bisa tidur.', 'dibaca' => true],
            ['ticket_id' => $t1->id, 'sender_id' => $guru1->id,  'pesan' => 'Terima kasih sudah mau berbagi, Rafi. Rasa cemas seperti itu wajar dan bisa diatasi. Bisa ceritakan lebih detail, sejak kapan kamu merasakan ini?', 'dibaca' => true],
            ['ticket_id' => $t1->id, 'sender_id' => $siswa1->id, 'pesan' => 'Saya masih belum bisa tidur pak, dan besok ada presentasi lagi...', 'dibaca' => false],
            ['ticket_id' => $t3->id, 'sender_id' => $siswa2->id, 'pesan' => 'Pak, teman saya sudah mau berbicara baik-baik. Terima kasih sarannya!', 'dibaca' => true],
            ['ticket_id' => $t3->id, 'sender_id' => $guru1->id,  'pesan' => 'Bagus sekali! Itu langkah yang sangat positif. Teruskan komunikasi yang baik ya Siti 😊', 'dibaca' => true],
        ];

        foreach ($messages as $m) {
            ChatMessage::create($m);
        }

        // ===== CATATAN KONSELING =====
        CatatanKonseling::create([
            'guru_id'   => $guru1->id,
            'siswa_id'  => $siswa1->id,
            'ticket_id' => $t1->id,
            'tanggal'   => '2026-03-15',
            'judul'     => 'Masalah Kepercayaan Diri',
            'masalah'   => 'Siswa mengalami rasa tidak percaya diri yang signifikan saat diminta tampil di depan kelas, menyebabkan penghindaran terhadap situasi sosial.',
            'tindakan'  => 'Dilakukan teknik cognitive restructuring dan pemberian tugas bertahap untuk meningkatkan rasa percaya diri. Dijadwalkan sesi lanjutan dalam 2 minggu.',
        ]);

        CatatanKonseling::create([
            'guru_id'   => $guru1->id,
            'siswa_id'  => $siswa2->id,
            'ticket_id' => $t3->id,
            'tanggal'   => '2026-03-10',
            'judul'     => 'Konflik Pertemanan',
            'masalah'   => 'Terdapat perselisihan antara siswa dengan sahabat dekatnya akibat kesalahpahaman komunikasi dalam tugas kelompok.',
            'tindakan'  => 'Dilakukan mediasi virtual dengan pendekatan komunikasi asertif. Siswa diarahkan untuk melakukan rekonsiliasi secara mandiri.',
        ]);

        CatatanKonseling::create([
            'guru_id'   => $guru2->id,
            'siswa_id'  => $siswa3->id,
            'ticket_id' => $t4->id,
            'tanggal'   => '2026-03-02',
            'judul'     => 'Kesulitan Akademik',
            'masalah'   => 'Siswa mengalami penurunan nilai drastis pada 3 mata pelajaran utama, disertai kehilangan motivasi belajar.',
            'tindakan'  => 'Identifikasi penyebab penurunan motivasi dan penyusunan jadwal belajar terstruktur. Koordinasi dengan wali kelas dilakukan.',
        ]);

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
            PengaturanLembaga::create(['key' => $key, 'value' => $value]);
        }

        $this->call(AsesmenSeeder::class);
    }
}
