# 📋 Sistem Informasi Manajemen Tugas Karyawan (M-TUGAS)

Aplikasi **Manajemen Tugas Karyawan (M-TUGAS)** berbasis **Laravel 11** yang dirancang untuk membantu pengawasan, pembagian, pengoperasian, serta pelaporan tugas pekerjaan antar **Admin** dan **Karyawan** secara efisien, terstruktur, dan berbasis peran (*role-based*).

---

## 🚀 Fitur Utama Sistem

### 1. 🔐 Autentikasi & Keamanan Sistem
- **Sistem Login & Logout**: Login menggunakan Email dan Password yang terenkripsi (Bcrypt Hash).
- **Middleware Proteksi (`checkLogin` & `checkRole`)**: Pembatasan hak akses halaman secara terpusat untuk memastikan hanya pengguna yang sah dan berwenang yang dapat membuka fitur tertentu.

### 2. 🛡️ Pemisahan Hak Akses (Role Separation)
- **Role Admin**:
  - Pengelolaan penuh Data User (Tambah, Edit, Hapus).
  - Pembuatan dan penugasan tugas kepada karyawan tertentu.
  - Pengubahan, pembaruan, dan penghapusan tugas.
  - Memantau seluruh aktivitas karyawan dan statistik performa tugas.
- **Role Karyawan**:
  - Melihat hanya tugas yang ditugaskan kepada dirinya sendiri.
  - Memperbarui status pengerjaan tugas (`Belum Dikerjakan`, `Sedang Dikerjakan`, `Selesai`).
  - Mengunggah file lampiran/bukti pengerjaan (Gambar, PDF, ZIP).
  - Memberikan respon dan tulisan pada kolom komentar/diskusi.

### 3. ⚙️ Otomatisasi Status Penugasan Karyawan (`is_tugas`)
- Sistem secara otomatis mendeteksi status keaktifan penugasan karyawan.
- Jika karyawan memiliki setidaknya satu tugas aktif (`Belum Dikerjakan`, `Sedang Dikerjakan`, atau `Revisi`), kolom `is_tugas` pada tabel `users` akan otomatis berubah menjadi `true` (`Sudah Di Tugaskan`).
- Jika seluruh tugas karyawan telah selesai atau dihapus, kolom `is_tugas` otomatis kembali bernilai `false` (`Bebas Tugas / Available`).

### 4. 📊 Visual UX & Dashboard Interactive
- **Kartu Statistik Real-time**: Menampilkan jumlah Total User, Karyawan Sibuk, Karyawan Available, Tugas Selesai, dan Tugas Dalam Proses.
- **Papan Tugas Kanban Board**: Tampilan visual 4 kolom (*Belum Dikerjakan*, *Sedang Dikerjakan*, *Revisi*, *Selesai*) untuk memudahkan pemantauan aliran pengerjaan tugas.
- **Filter & Search Lanjutan**: Filter tugas berdasarkan Judul, Karyawan Penanggung Jawab, Prioritas (Tinggi, Sedang, Rendah), Status Pengerjaan, dan Rentang Tanggal.

### 5. ⏰ Peringatan Batas Waktu (Deadline Alert)
Indikator badge warna otomatis berdasarkan waktu deadline:
- 🔴 **Overdue / Terlewat**: Tugas belum selesai dan telah melewati batas waktu.
- 🟡 **Mendekati Deadline (< 24 Jam)**: Tugas yang waktu deadline-nya kurang dari 24 jam.
- 🟢 **Selesai / Tepat Waktu**: Tugas yang berhasil diselesaikan atau masih dalam masa tenggat aman.

### 6. 📁 Upload Lampiran & Kolam Komentar Diskusi
- **Upload Bukti Pengerjaan**: Dukungan pengunggahan berkas bukti kerja (JPG, PNG, PDF, ZIP, RAR, DOCX) maksimal 10MB per tugas.
- **Komentar & Catatan Revisi**: Fitur obrolan/diskusi per tugas antara Admin dan Karyawan untuk memperjelas instruksi atau revisi pekerjaan.

### 7. 📄 Ekspor Laporan
- **Export PDF**: Cetak laporan rekapitulasi penugasan berformat siap cetak.
- **Export Excel (CSV)**: Unduh data rekapitulasi tugas dalam format CSV/Excel.

---

## 🗄️ Skema Database

```mermaid
erDiagram
    USERS ||--o{ TUGAS : "memiliki / mengerjakan"
    USERS ||--o{ TUGAS_KOMENTAR : "menulis"
    TUGAS ||--o{ TUGAS_KOMENTAR : "memiliki"

    USERS {
        bigint id PK
        string nama
        string email UK
        enum jabatan "Admin, Karyawan"
        string password
        boolean is_tugas
        timestamps created_at_updated_at
    }

    TUGAS {
        bigint id PK
        string judul
        text deskripsi
        bigint user_id FK
        datetime tgl_mulai
        datetime deadline
        enum prioritas "Tinggi, Sedang, Rendah"
        enum status "Belum Dikerjakan, Sedang Dikerjakan, Selesai, Revisi"
        string lampiran
        text catatan_karyawan
        text catatan_admin
        timestamps created_at_updated_at
    }

    TUGAS_KOMENTAR {
        bigint id PK
        bigint tugas_id FK
        bigint user_id FK
        text komentar
        timestamps created_at_updated_at
    }
```

---

## 🛠️ Struktur Direktori Proyek

- **`app/Http/Controllers/`**:
  - `AuthController.php` - Penanganan Login & Logout.
  - `DashboardController.php` - Penghitungan statistik live dan ringkasan tugas.
  - `UserController.php` - CRUD Pengelolaan Data User (Admin).
  - `TugasController.php` - CRUD Tugas, Kanban Board, Upload Lampiran, Komentar, dan Export PDF/Excel.
- **`app/Http/Middleware/`**:
  - `checkLogin.php` - Proteksi otentikasi sesi.
  - `CheckRole.php` - Proteksi pembatasan wewenang role (Admin vs Karyawan).
- **`app/Models/`**:
  - `User.php` - Model User & logika penentuan `is_tugas`.
  - `Tugas.php` - Model Tugas & logika penentuan badge `deadlineAlert`.
  - `TugasKomentar.php` - Model Diskusi Komentar.
- **`database/migrations/`**:
  - Migrasi skema tabel `users`, `tugas`, dan `tugas_komentar`.
- **`resources/views/`**:
  - `auth/` - Tampilan Halaman Login.
  - `layouts/` - Master Template App, Header, Sidebar Dinamis, dan Footer.
  - `admin/user/` - View Index, Create, dan Edit User.
  - `admin/tugas/` - View Index, Create, Edit, Detail (`show`), Kanban Board, dan Export PDF.

---

## 🔑 Data Pengguna Default (Seeder)

Setelah menjalankan seeder database, gunakan akun berikut untuk masuk ke sistem:

| Peran (Role) | Email | Password | Nama |
| :--- | :--- | :--- | :--- |
| **Admin** | `samsul@example.com` | `12345678` | samsul |
| **Karyawan 1** | `huda@example.com` | `12345678` | huda |
| **Karyawan 2** | `samsulhuda@example.com` | `12345678` | samsul huda |

---

## 💻 Cara Menjalankan Proyek

1. **Konfigurasi Database (.env)**:
   Pastikan konfigurasi koneksi database di file `.env` sudah sesuai (MySQL):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_manajemen_tugas
   DB_USERNAME=root
   DB_PASSWORD=
   ```

2. **Jalankan Migrasi & Seeder Database**:
   ```bash
   php artisan migrate:fresh --seed
   ```

3. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```

4. **Akses Aplikasi**:
   Buka browser dan buka `http://127.0.0.1:8000/login`.
