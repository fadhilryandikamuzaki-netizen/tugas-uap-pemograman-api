# Daftar Endpoint REST API — Klinik Hewan

Base URL (lokal): `http://localhost:8000/api` (atau `http://localhost/UAS/api` pada XAMPP).
Seluruh endpoint (kecuali `/auth/login`) memerlukan sesi login petugas yang valid (mengembalikan HTTP `401` jika belum login).

---

## 1. Login Petugas
- **Metode**: `POST`
- **Alamat**: `/api/auth/login`
- **Fungsi**: Memverifikasi nama pengguna dan kata sandi petugas serta membuat sesi login.
- **Contoh Permintaan**:
```json
{
  "username": "carol",
  "password": "CarolKlinik#26"
}
```
- **Contoh Jawaban (`200 OK`)**:
```json
{
  "success": true,
  "message": "Login berhasil.",
  "data": {
    "id": 1,
    "username": "carol",
    "full_name": "Carol (Resepsionis)",
    "role": "petugas"
  }
}
```

---

## 2. Logout Petugas
- **Metode**: `POST`
- **Alamat**: `/api/auth/logout`
- **Fungsi**: Mengakhiri sesi login petugas saat ini.
- **Contoh Permintaan**: *(body kosong)*
- **Contoh Jawaban (`200 OK`)**:
```json
{
  "success": true,
  "message": "Logout berhasil."
}
```

---

## 3. Cek Sesi Petugas Saat Ini
- **Metode**: `GET`
- **Alamat**: `/api/auth/me`
- **Fungsi**: Mengambil profil petugas yang sedang login.
- **Contoh Permintaan**: *(tanpa body)*
- **Contoh Jawaban (`200 OK`)**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "username": "carol",
    "full_name": "Carol (Resepsionis)",
    "role": "petugas"
  }
}
```

---

## 4. Cari / Daftar Pasien Hewan
- **Metode**: `GET`
- **Alamat**: `/api/pets?q=Milo`
- **Fungsi**: Mencari data hewan berdasarkan **nama hewan** atau **nomor HP pemilik** (jika `q` kosong, menampilkan daftar pasien terbaru).
- **Contoh Permintaan**: `GET /api/pets?q=Milo`
- **Contoh Jawaban (`200 OK`)**:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Milo",
      "species": "Kucing",
      "age": "2 tahun",
      "owner_name": "Budi Santoso",
      "owner_phone": "081234567801",
      "created_at": "2026-12-20 14:00:00"
    },
    {
      "id": 2,
      "name": "Milo",
      "species": "Anjing",
      "age": "4 tahun",
      "owner_name": "Siti Aminah",
      "owner_phone": "081298765432",
      "created_at": "2026-12-20 14:00:00"
    }
  ]
}
```

---

## 5. Tambah Data Hewan Baru
- **Metode**: `POST`
- **Alamat**: `/api/pets`
- **Fungsi**: Menyimpan data pasien hewan baru beserta data pemiliknya.
- **Contoh Permintaan**:
```json
{
  "name": "Mochi",
  "species": "Kucing",
  "age": "1 tahun",
  "owner_name": "Rina Wijaya",
  "owner_phone": "085611223344"
}
```
- **Contoh Jawaban (`201 Created`)**:
```json
{
  "success": true,
  "message": "Data hewan berhasil disimpan.",
  "data": {
    "id": 5,
    "name": "Mochi",
    "species": "Kucing",
    "age": "1 tahun",
    "owner_name": "Rina Wijaya",
    "owner_phone": "085611223344",
    "created_at": "2026-12-20 14:55:00"
  }
}
```

---

## 6. Lihat Riwayat Kunjungan Pasien
- **Metode**: `GET`
- **Alamat**: `/api/pets/{id}/visits`
- **Fungsi**: Mengambil detail hewan dan seluruh riwayat kunjungannya (tanggal, keluhan, ringkasan, urgensi, dan status akhir termasuk `selesai` dan `batal`).
- **Contoh Permintaan**: `GET /api/pets/1/visits`
- **Contoh Jawaban (`200 OK`)**:
```json
{
  "success": true,
  "data": {
    "pet": {
      "id": 1,
      "name": "Milo",
      "species": "Kucing",
      "age": "2 tahun",
      "owner_name": "Budi Santoso",
      "owner_phone": "081234567801"
    },
    "visits": [
      {
        "id": 1,
        "visit_date": "2026-12-20 14:25:00",
        "complaint_raw": "Kucing hanya mau potong kuku rutin dan cek telinga.",
        "complaint_summary": "Potong kuku rutin dan pemeriksaan telinga.",
        "urgency": "rendah",
        "ai_suggested_urgency": "rendah",
        "ai_used": 1,
        "status": "menunggu",
        "registered_by_name": "Carol (Resepsionis)"
      }
    ]
  }
}
```

---

## 7. Ambil Daftar Antrean Aktif
- **Metode**: `GET`
- **Alamat**: `/api/visits/queue`
- **Fungsi**: Mengambil kunjungan berstatus `menunggu` dan `diperiksa`, diurutkan dengan aturan **darurat paling atas**, sedangkan **sedang & rendah tetap sesuai urutan datang (FIFO)**.
- **Contoh Permintaan**: `GET /api/visits/queue`
- **Contoh Jawaban (`200 OK`)**:
```json
{
  "success": true,
  "data": [
    {
      "id": 3,
      "pet_id": 2,
      "complaint_raw": "Anjing tiba-tiba kejang selama 2 menit di rumah dan terlihat lemas.",
      "complaint_summary": "Anjing mengalami kejang selama 2 menit dan tampak lemas.",
      "urgency": "darurat",
      "status": "menunggu",
      "visit_date": "2026-12-20 14:45:00",
      "pet_name": "Milo",
      "species": "Anjing",
      "age": "4 tahun",
      "owner_name": "Siti Aminah",
      "owner_phone": "081298765432"
    }
  ]
}
```

---

## 8. Daftarkan Kunjungan Baru ke Antrean
- **Metode**: `POST`
- **Alamat**: `/api/visits`
- **Fungsi**: Menyimpan kunjungan baru setelah ringkasan dan tingkat urgensi diperiksa oleh petugas.
- **Contoh Permintaan**:
```json
{
  "pet_id": 3,
  "complaint_raw": "Dok, si Mochi dari kemarin lemes, tadi pagi muntah, tapi dia habis makan ikan tetangga.",
  "complaint_summary": "Mochi tampak lemas sejak kemarin dan sempat muntah pagi ini setelah makan ikan.",
  "urgency": "sedang",
  "ai_suggested_urgency": "sedang",
  "ai_used": true
}
```
- **Contoh Jawaban (`201 Created`)**:
```json
{
  "success": true,
  "message": "Kunjungan berhasil didaftarkan ke antrean.",
  "data": {
    "id": 5,
    "pet_id": 3,
    "urgency": "sedang",
    "status": "menunggu",
    "pet_name": "Mochi",
    "species": "Kucing"
  }
}
```

---

## 9. Ubah Status Kunjungan
- **Metode**: `PATCH`
- **Alamat**: `/api/visits/{id}/status`
- **Fungsi**: Mengubah status kunjungan menjadi `menunggu`, `diperiksa`, `selesai`, atau `batal` (tidak ada endpoint DELETE karena data tidak boleh dihapus).
- **Contoh Permintaan**:
```json
{
  "status": "diperiksa"
}
```
- **Contoh Jawaban (`200 OK`)**:
```json
{
  "success": true,
  "message": "Status kunjungan berhasil diperbarui menjadi \"diperiksa\".",
  "data": {
    "id": 5,
    "status": "diperiksa"
  }
}
```

---

## 10. Triase Keluhan dengan AI (OmniRoute)
- **Metode**: `POST`
- **Alamat**: `/api/ai/triage`
- **Fungsi**: Mengirim keluhan ke `https://omni.ib-center.com/v1/chat/completions` dari sisi server untuk meringkas keluhan (1–2 kalimat) dan mengusulkan tingkat urgensi tanpa diagnosis maupun nama obat.
- **Contoh Permintaan**:
```json
{
  "complaint": "Dok, si Mochi dari kemarin lemes, tadi pagi muntah, tapi dia habis makan ikan tetangga."
}
```
- **Contoh Jawaban Sukses (`200 OK`)**:
```json
{
  "success": true,
  "message": "Usulan AI berhasil dibuat. Silakan periksa sebelum menyimpan.",
  "data": {
    "summary": "Kucing lemas sejak kemarin dan mengalami muntah pagi ini setelah makan ikan.",
    "urgency": "sedang"
  }
}
```
- **Contoh Jawaban Fallback jika AI Gagal / Lambat (`502 Bad Gateway` / `503 Service Unavailable`)**:
```json
{
  "success": false,
  "fallback_manual": true,
  "message": "AI OmniRoute sedang tidak dapat dihubungi atau lambat. Pendaftaran tetap bisa dilanjutkan secara manual."
}
```
