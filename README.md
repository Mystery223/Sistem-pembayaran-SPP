# Sistem Pembayaran Sekolah

Sistem manajemen pembayaran sekolah dengan template admin yang clean, modern, dan responsif.

## Fitur Utama

### 1. Autentikasi Multi-Peran
- **Admin (Tata Usaha/Bendahara)**: Akses penuh untuk input, edit, dan hapus data
- **Siswa (Wali Murid)**: Hanya bisa melihat data tagihan dan riwayat pembayaran sendiri
- **Pimpinan (Kepala Sekolah)**: Hanya bisa melihat laporan dan rekapitulasi

### 2. Manajemen Data Master
- **Data Siswa**: Input, edit, hapus, dan pencarian siswa
- **Data Kelas**: Manajemen kelas (X-A, XI-B, XII-C, dll)
- **Tahun Ajaran**: Manajemen tahun ajaran aktif
- **Jenis Pembayaran**: Manajemen jenis tagihan (Syahriyah, Uang Gedung, LKS, Infaq, dll)

### 3. Transaksi Pembayaran
- Formulir input pembayaran dengan validasi
- Cetak kuitansi/bukti bayar otomatis
- Riwayat transaksi harian
- Update status pembayaran otomatis

### 4. Laporan & Rekapitulasi
- **Kartu SPP Per Siswa**: Menampilkan status pembayaran per bulan (LUNAS/BELUM LUNAS)
- **Laporan Tunggakan**: Daftar siswa yang belum membayar
- **Laporan Pemasukan**: Rekapitulasi pemasukan per hari/minggu/bulan
- **Rekapitulasi Per Kelas**: Status pembayaran per kelas

## Instalasi

1. Clone repository atau extract project
2. Install dependencies:
```bash
composer install
npm install
```

3. Copy file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Konfigurasi database di file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

6. Jalankan migration dan seeder:
```bash
php artisan migrate
php artisan db:seed
```

7. Build assets:
```bash
npm run build
```

8. Jalankan server:
```bash
php artisan serve
```

## Kredensial Default

Setelah menjalankan seeder, gunakan kredensial berikut:

- **Admin**: 
  - Email: `admin@school.com`
  - Password: `password`

- **Pimpinan**: 
  - Email: `pimpinan@school.com`
  - Password: `password`

- **Siswa**: 
  - Email: `siswa@student.com` (atau sesuai data seeder)
  - Password: `password`

## Struktur Database

### Tabel Utama:
- `users` - Data pengguna dengan role
- `classes` - Data kelas
- `academic_years` - Tahun ajaran
- `students` - Data siswa
- `payment_types` - Jenis pembayaran
- `transactions` - Transaksi pembayaran
- `payment_details` - Detail pembayaran per bulan

## Teknologi

- **Framework**: Laravel 12
- **Frontend**: Tailwind CSS 4
- **Database**: MySQL/SQLite
- **Authentication**: Custom multi-role

## Struktur File

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Controller untuk admin
│   │   ├── Auth/           # Controller autentikasi
│   │   └── ReportController.php
│   └── Middleware/
│       └── RoleMiddleware.php
├── Models/                  # Model Eloquent
resources/
└── views/
    ├── layouts/
    │   └── app.blade.php   # Layout utama
    ├── auth/
    │   └── login.blade.php # Halaman login
    └── admin/              # View untuk admin
```

## Penggunaan

### Admin
1. Login sebagai admin
2. Input data master (Siswa, Kelas, Tahun Ajaran, Jenis Pembayaran)
3. Input transaksi pembayaran
4. Cetak kuitansi
5. Lihat laporan

### Siswa/Wali Murid
1. Login dengan akun siswa
2. Lihat dashboard dengan ringkasan pembayaran
3. Lihat riwayat pembayaran lengkap
4. Lihat status pembayaran per bulan

### Pimpinan
1. Login sebagai pimpinan
2. Lihat dashboard dengan statistik
3. Lihat laporan pemasukan
4. Lihat rekapitulasi

## Catatan Penting

1. Pastikan tahun ajaran aktif sudah diset sebelum input transaksi
2. Untuk pembayaran bulanan, pilih bulan yang sesuai
3. Sistem akan otomatis update status pembayaran (LUNAS/BELUM LUNAS)
4. Kuitansi dapat dicetak langsung setelah input transaksi

## Pengembangan

Untuk development dengan hot reload:
```bash
npm run dev
php artisan serve
```

## Lisensi

MIT License
