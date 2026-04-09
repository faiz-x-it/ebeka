# E-BK Laravel Integration — Walkthrough

## ✅ Integrasi Selesai

Seluruh sistem E-BK online telah berhasil diintegrasikan ke dalam proyek Laravel 12.

---

## Yang Dibuat

### 📦 Database (Migrations + Seeder)
| File | Deskripsi |
|------|-----------|
| `add_ebk_columns_to_users_table` | Tambah kolom role, NIS, kelas, HP, spesialisasi, dll |
| `create_layanan_konseling_table` | Kategori jenis konseling |
| `create_tickets_table` | Tiket konsultasi |
| `create_chat_messages_table` | Pesan chat per tiket |
| `create_catatan_konseling_table` | Catatan konseling guru |
| `create_ebk_notifications_table` | Notifikasi sistem |
| `create_pengaturan_lembaga_table` | Pengaturan sekolah |
| [DatabaseSeeder](file:///c:/Users/ASUS/Herd/ebeka/database/seeders/DatabaseSeeder.php#14-255) | 9 user sample, 5 tiket, 7 pesan, 3 catatan, konfigurasi |

### 🧩 Models
[User](file:///c:/Users/ASUS/Herd/ebeka/app/Models/User.php#11-77), [Ticket](file:///c:/Users/ASUS/Herd/ebeka/app/Models/Ticket.php#7-68), [ChatMessage](file:///c:/Users/ASUS/Herd/ebeka/app/Models/ChatMessage.php#7-23), [LayananKonseling](file:///c:/Users/ASUS/Herd/ebeka/app/Models/LayananKonseling.php#7-20), [CatatanKonseling](file:///c:/Users/ASUS/Herd/ebeka/app/Models/CatatanKonseling.php#7-30), [EbkNotification](file:///c:/Users/ASUS/Herd/ebeka/app/Models/EbkNotification.php#7-23), [PengaturanLembaga](file:///c:/Users/ASUS/Herd/ebeka/app/Models/PengaturanLembaga.php#7-23)

### 🎮 Controllers (EBK namespace)
[DashboardController](file:///c:/Users/ASUS/Herd/ebeka/app/Http/Controllers/EBK/DashboardController.php#12-57), [UserController](file:///c:/Users/ASUS/Herd/ebeka/app/Http/Controllers/EBK/UserController.php#11-91), [TicketController](file:///c:/Users/ASUS/Herd/ebeka/app/Http/Controllers/EBK/TicketController.php#14-119), [ChatController](file:///c:/Users/ASUS/Herd/ebeka/app/Http/Controllers/EBK/ChatController.php#15-139), [CatatanKonselingController](file:///c:/Users/ASUS/Herd/ebeka/app/Http/Controllers/EBK/CatatanKonselingController.php#12-75), [LayananKonselingController](file:///c:/Users/ASUS/Herd/ebeka/app/Http/Controllers/EBK/LayananKonselingController.php#9-50), [RekapController](file:///c:/Users/ASUS/Herd/ebeka/app/Http/Controllers/EBK/RekapController.php#12-58), [PengaturanController](file:///c:/Users/ASUS/Herd/ebeka/app/Http/Controllers/EBK/PengaturanController.php#9-32), [NotificationController](file:///c:/Users/ASUS/Herd/ebeka/app/Http/Controllers/EBK/NotificationController.php#10-40)

### 📡 Real-time (Pusher)
- `Events/MessageSent` — broadcast per private channel `chat.{ticketId}`
- `Events/NotificationSent` — broadcast per `user.{userId}`
- [routes/channels.php](file:///c:/Users/ASUS/Herd/ebeka/routes/channels.php) — otorisasi channel broadcasting
- Frontend Pusher.js terintegrasi di layout

### 🛣️ Routes (31 routes)
Semua route `/ebk/*` diproteksi middleware `auth` + `role` sesuai peran.

### 🖥️ Blade Views
`layout`, `dashboard`, `users/index`, `tickets/index`, `chat/index`, `catatan/index`, `rekap/index`, `layanan/index`, `pengaturan/index`, `ajukan/index`, `profil/index`

---

## Screenshot Hasil Verifikasi

![Super Admin Dashboard](C:\Users\ASUS\.gemini\antigravity\brain\6b3c336c-895f-4e21-a98f-ed9781d83bde\superadmin_dashboard_1774014714984.png)
*Dashboard Super Admin dengan statistik real-data dari seeder*

![Guru Chat Real-time](C:\Users\ASUS\.gemini\antigravity\brain\6b3c336c-895f-4e21-a98f-ed9781d83bde\guru_chat_1774015067647.png)
*Chat page Guru BK dengan riwayat percakapan dari database*

---

## Akun Login Tersedia

| Email | Password | Role |
|-------|----------|------|
| `superadmin@ebk.test` | `password123` | Super Admin |
| `admin@ebk.test` | `password123` | Admin |
| `hendra@ebk.test` | `password123` | Guru BK |
| `ratna@ebk.test` | `password123` | Guru BK |
| `rafi@ebk.test` | `password123` | Siswa |
| `siti@ebk.test` | `password123` | Siswa |

Login via: **http://ebeka.test/login**

---

## Catatan Pusher

Kredensial Pusher sudah terpasang di [.env](file:///c:/Users/ASUS/Herd/ebeka/.env). Pastikan akun Pusher aktif agar real-time chat berjalan. Jika perlu beralih ke Laravel Reverb (lokal), jalankan:
```bash
php artisan reverb:install
```
Lalu ubah `BROADCAST_CONNECTION=reverb` di [.env](file:///c:/Users/ASUS/Herd/ebeka/.env).
