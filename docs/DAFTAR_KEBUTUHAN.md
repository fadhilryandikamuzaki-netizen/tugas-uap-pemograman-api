# Daftar Kebutuhan Aplikasi — Studi Kasus 1: Klinik Hewan

Disusun berdasarkan analisis percakapan antara **Peter** (Developer), **Carol** (Resepsionis/Staf), **Steve** (Dokter), dan **Staf lain** dengan memperhatikan **keputusan akhir** yang disepakati.

---

## 1. Kebutuhan Fungsional (Disepakati untuk Dibuat)

### A. Autentikasi & Hak Akses
1. **Login Khusus Petugas**: Aplikasi hanya boleh diakses oleh petugas klinik (resepsionis & dokter) menggunakan nama pengguna dan kata sandi (bukan kata sandi lemah seperti `klinik123`).
2. **Logout**: Petugas dapat keluar dari sesi aplikasi.
3. **Pemilik Hewan Tidak Memiliki Akses**: Aplikasi tidak menyediakan halaman atau login untuk pemilik hewan.

### B. Manajemen Data Hewan & Pencarian Pasien Lama
4. **Pencatatan Data Hewan**: Sistem mencatat nama hewan, jenis hewan (kucing, anjing, kelinci, dll.), umur, nama pemilik, dan nomor HP pemilik.
5. **Pencarian Pasien Lama**: Petugas dapat mencari pasien berdasarkan **nama hewan** maupun **nomor HP pemilik** (untuk membedakan hewan dengan nama sama seperti "Milo", atau ketika pemilik lupa nama pendaftaran hewannya).
6. **Riwayat Kunjungan Pasien**: Saat pasien dipilih, petugas dapat melihat riwayat kunjungannya meliputi tanggal kunjungan, keluhan, dan status akhir kunjungan (selesai / batal).

### C. Pendaftaran Kunjungan & Manajemen Antrean
7. **Pendaftaran Kunjungan**: Petugas memilih pasien, menuliskan keluhan pemilik, meninjau ringkasan serta tingkat urgensi, lalu menyimpan kunjungan ke antrean dengan status awal `menunggu`.
8. **Aturan Pengurutan Antrean (Keputusan Akhir)**:
   - Kunjungan dengan tingkat urgensi **darurat** selalu ditempatkan di urutan paling atas.
   - Kunjungan selain darurat (**sedang** dan **rendah**) tetap diurutkan berdasarkan **waktu kedatangan (FIFO)** — pasien sedang dan rendah **tidak saling menyalip**.
9. **Perubahan Status dari Layar Antrean**: Petugas/dokter dapat mengubah status kunjungan langsung dari layar antrean: `menunggu` → `diperiksa` → `selesai`, atau `batal`.
10. **Penyaringan Antrean Aktif**: Kunjungan yang sudah berstatus `selesai` atau `batal` otomatis tidak tampil di daftar antrean aktif, namun tetap tersimpan di riwayat kunjungan.
11. **Larangan Hapus Kunjungan (Audit Trail)**: Data kunjungan **tidak boleh dihapus**. Jika terjadi kesalahan input, kunjungan hanya ditandai `batal` dan tetap tercatat di riwayat.

### D. Fitur AI Triase melalui OmniRoute
12. **Ringkasan Keluhan & Usulan Urgensi**: AI menerima keluhan pemilik yang panjang, meringkasnya menjadi **1–2 kalimat**, dan mengusulkan tingkat urgensi (`rendah`, `sedang`, atau `darurat`).
13. **Batasan Konten AI**: AI **dilarang memberikan diagnosis** dan **dilarang menyebut nama obat**.
14. **Human-in-the-Loop (Usulan Saja)**: Keluaran AI ditampilkan terlebih dahulu kepada petugas untuk diperiksa dan dapat diubah sebelum disimpan.
15. **Penanganan Kegagalan AI (Graceful Fallback)**: Jika layanan AI gagal, lambat/timeout, atau internet putus, sistem menampilkan pesan pemberitahuan dan pendaftaran tetap dapat dilanjutkan secara manual.

---

## 2. Kebutuhan Non-Fungsional & Keamanan
1. **API Key di Sisi Server**: API key OmniRoute hanya disimpan dan dipakai di kode server (`.env` / `config/ai.local.php`), tidak pernah dikirim ke JavaScript browser, dan tidak ikut dikumpulkan.
2. **Keamanan Dasar**: Kata sandi di-hash dengan `bcrypt` (`password_hash`), sesi menggunakan cookie `HttpOnly`, query database memakai PDO Prepared Statements, dan seluruh input divalidasi di server.
3. **Arsitektur**: PHP Native, MySQL, dan REST API JSON minimal 5 endpoint (tersedia 10 endpoint).

---

## 3. Fitur yang Ditolak / Tidak Dibuat (Keputusan Akhir)
Sesuai percakapan, fitur berikut **tidak** dibuat pada versi ini:
1. **Pembayaran QR, cetak struk, dan laporan keuangan bulanan** — Ditolak karena klinik masih menggunakan mesin kasir yang ada.
2. **Notifikasi WhatsApp otomatis ke pemilik** — Ditunda ke tahap berikutnya (saat ini masih dipanggil langsung).
3. **Penghapusan data kunjungan (DELETE)** — Ditolak oleh Carol untuk menjaga bukti riwayat kunjungan; diganti menjadi status `batal`.
4. **Akses/login untuk pemilik hewan** — Ditolak karena aplikasi khusus untuk petugas klinik.
