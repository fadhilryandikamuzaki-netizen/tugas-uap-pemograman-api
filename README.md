# Aplikasi Antrean & Triase Klinik Hewan (UAP Pemrograman API)

Aplikasi web berbasis **PHP 8+**, **MySQL**, dan **REST API** dengan fitur ringkasan keluhan & usulan urgensi berbasis AI melalui **OmniRoute**.

---

## Cara Menaruh API Key & Nama Model OmniRoute

> **Penting:** API key **hanya** disimpan di sisi server dan **tidak boleh** ditaruh di JavaScript browser maupun ikut dikumpulkan.

Pilih salah satu dari dua cara berikut:

### Cara 1 — Menggunakan file `.env` (Disarankan)
1. Salin file `.env.example` menjadi `.env` di folder root proyek.
2. Isi `OMNIROUTE_API_KEY` dan `OMNIROUTE_MODEL` sesuai yang diberikan di ruang ujian:
```env
OMNIROUTE_ENDPOINT=https://omni.ib-center.com/v1/chat/completions
OMNIROUTE_API_KEY=isi_api_key_dari_ruang_ujian
OMNIROUTE_MODEL=isi_nama_model_dari_ruang_ujian
OMNIROUTE_TIMEOUT=15
```

### Cara 2 — Menggunakan file `config/ai.local.php`
1. Salin `config/ai.example.php` menjadi `config/ai.local.php`.
2. Isi nilai `api_key` dan `model` di dalamnya.

*(File `.env` dan `config/ai.local.php` sudah tercatat di `.gitignore` agar tidak ikut terkumpul).*

---

## Cara Menjalankan Proyek

### 1. Siapkan Basis Data MySQL
1. Pastikan MySQL berjalan (misalnya melalui XAMPP / Laragon).
2. Import file `database/schema.sql` melalui phpMyAdmin atau terminal MySQL:
   - Membuat database `klinik_hewan`
   - Membuat tabel `users`, `pets`, dan `visits`
   - Mengisi data awal petugas & contoh pasien/antrean.
3. Jika kredensial MySQL Anda berbeda dari default (`127.0.0.1`, user `root`, password kosong), sesuaikan di file `.env` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).

### 2. Jalankan Web Server
**Opsi A — PHP Built-in Server (Cepat):**
```powershell
php -S localhost:8000 router.php
```
Lalu buka browser ke: `http://localhost:8000`

**Opsi B — XAMPP Apache:**
1. Salin atau letakkan folder proyek ke `C:\xampp\htdocs\UAS`.
2. Pastikan `mod_rewrite` aktif di Apache.
3. Buka browser ke: `http://localhost/UAS/public/login.php`

---

## Akun Petugas (Demo)
- **Resepsionis**: `carol` / `CarolKlinik#26`
- **Dokter**: `steve` / `SteveDokter#26`

---

## Dokumen Terkait
- [Daftar Kebutuhan Aplikasi](docs/DAFTAR_KEBUTUHAN.md)
- [Daftar Endpoint REST API](docs/DAFTAR_ENDPOINT.md)
- [Skema Basis Data SQL](database/schema.sql)
