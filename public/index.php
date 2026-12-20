<?php
require_once __DIR__ . '/../api/helpers.php';
startAppSession();
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$currentUser = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrean &amp; Triase — Klinik Hewan</title>
    <link rel="icon" type="image/jpeg" href="assets/img/logo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark clinic-navbar py-2">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <img src="assets/img/logo.jpg" alt="Logo Klinik Hewan" class="clinic-logo-nav">
                <div>
                    <div class="lh-1">Klinik Hewan</div>
                    <small class="fw-normal opacity-75" style="font-size: 0.72rem;">Klinik &amp; Perawatan Hewan</small>
                </div>
            </a>
            <div class="d-flex align-items-center gap-3 text-white">
                <div class="d-none d-sm-flex align-items-center gap-2 bg-white bg-opacity-10 px-3 py-1 rounded-pill small">
                    <i class="bi bi-person-circle"></i>
                    <span><?= htmlspecialchars($currentUser['full_name']) ?></span>
                    <span class="badge bg-white text-dark text-uppercase" style="font-size: 0.68rem;"><?= htmlspecialchars($currentUser['role']) ?></span>
                </div>
                <button id="logoutBtn" class="btn btn-outline-light btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4">
        <!-- Toast / Global Alert -->
        <div id="globalAlert" class="alert d-none alert-dismissible fade show rounded-3 shadow-sm" role="alert">
            <span id="globalAlertMsg"></span>
            <button type="button" class="btn-close" onclick="hideGlobalAlert()"></button>
        </div>

        <!-- Banner Iklan / Info Klinik Bergerak (Tampil untuk Semua Role) -->
        <div class="promo-banner-wrap mb-4">
            <div id="clinicPromoCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="promo-slide">
                            <img src="assets/img/banner-1.jpg" alt="Kucing dan Anjing di Klinik Hewan" class="promo-bg-img promo-kenburns-a">
                            <div class="promo-overlay"></div>
                            <div class="promo-content d-flex justify-content-between align-items-center gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="assets/img/logo.jpg" alt="Logo Klinik Hewan" class="promo-logo-badge d-none d-sm-block">
                                    <div>
                                        <span class="badge bg-white text-dark mb-1">Klinik &amp; Perawatan Hewan</span>
                                        <h5 class="fw-bold mb-1">Pelayanan Cepat, Tanggap &amp; Penuh Kasih</h5>
                                        <p class="mb-0 small opacity-90" style="max-width: 560px;">Melayani pemeriksaan umum, vaksinasi rutin, perawatan luka, dan penanganan darurat hewan kesayangan Anda.</p>
                                    </div>
                                </div>
                                <div class="d-none d-lg-block text-end bg-dark bg-opacity-50 px-3 py-2 rounded-3">
                                    <div class="small opacity-75">Jam Operasional</div>
                                    <div class="fw-bold fs-6">08.00 &ndash; 20.00 WIB</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="promo-slide">
                            <img src="assets/img/banner-2.jpg" alt="Dokter Memeriksa Anjing" class="promo-bg-img promo-kenburns-b">
                            <div class="promo-overlay"></div>
                            <div class="promo-content d-flex justify-content-between align-items-center gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="assets/img/logo.jpg" alt="Logo Klinik Hewan" class="promo-logo-badge d-none d-sm-block">
                                    <div>
                                        <span class="badge bg-danger mb-1">Prioritas Triase Darurat</span>
                                        <h5 class="fw-bold mb-1">Kasus Darurat Langsung Ditangani di Antrean Teratas</h5>
                                        <p class="mb-0 small opacity-90" style="max-width: 560px;">Didukung AI Triase OmniRoute untuk meringkas keluhan pemilik secara cepat tanpa menggantikan keputusan dokter.</p>
                                    </div>
                                </div>
                                <div class="d-none d-lg-block text-end bg-dark bg-opacity-50 px-3 py-2 rounded-3">
                                    <div class="small opacity-75">Layanan IGD Hewan</div>
                                    <div class="fw-bold fs-6">Siaga Setiap Hari</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="promo-slide">
                            <img src="assets/img/banner-3.jpg" alt="Kelinci dan Kucing di Ruang Perawatan" class="promo-bg-img promo-kenburns-a">
                            <div class="promo-overlay"></div>
                            <div class="promo-content d-flex justify-content-between align-items-center gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="assets/img/logo.jpg" alt="Logo Klinik Hewan" class="promo-logo-badge d-none d-sm-block">
                                    <div>
                                        <span class="badge bg-warning text-dark mb-1">Info Petugas Klinik</span>
                                        <h5 class="fw-bold mb-1">Pencarian Pasien Mudah via Nama Hewan &amp; No. HP</h5>
                                        <p class="mb-0 small opacity-90" style="max-width: 560px;">Pastikan nomor HP pemilik selalu dicatat agar riwayat kunjungan pasien lama mudah ditemukan.</p>
                                    </div>
                                </div>
                                <div class="d-none d-lg-block text-end bg-dark bg-opacity-50 px-3 py-2 rounded-3">
                                    <div class="small opacity-75">Riwayat Digital</div>
                                    <div class="fw-bold fs-6">Aman &amp; Tersimpan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clinic-ticker">
                <div class="clinic-ticker-track">
                    <i class="bi bi-megaphone-fill text-warning me-2"></i>
                    Selamat datang di <strong>Klinik Hewan &mdash; Klinik &amp; Perawatan Hewan</strong> &bull;
                    Pasien dengan kondisi <strong>DARURAT</strong> (kejang, sesak napas, perdarahan) otomatis naik ke antrean teratas &bull;
                    Pasien <strong>Sedang &amp; Ringan</strong> dilayani sesuai urutan kedatangan &bull;
                    Gunakan tombol <strong>AI OmniRoute</strong> untuk meringkas keluhan sebelum disimpan.
                </div>
            </div>
        </div>

        <!-- Ringkasan Statistik Antrean -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-card d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Total Antrean Aktif</div>
                        <div class="fs-3 fw-bold" id="statTotal">0</div>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Kasus Darurat</div>
                        <div class="fs-3 fw-bold text-danger" id="statDarurat">0</div>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Sedang Diperiksa</div>
                        <div class="fs-3 fw-bold text-info" id="statDiperiksa">0</div>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-clipboard2-pulse-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Menunggu</div>
                        <div class="fs-3 fw-bold text-success" id="statMenunggu">0</div>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigasi Tab -->
        <ul class="nav nav-pills clinic-tabs gap-2 mb-4" id="mainTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-queue" data-bs-toggle="tab" data-bs-target="#pane-queue" type="button" role="tab">
                    <i class="bi bi-list-ol me-1"></i> Antrean &amp; Pendaftaran
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-patients" data-bs-toggle="tab" data-bs-target="#pane-patients" type="button" role="tab">
                    <i class="bi bi-search me-1"></i> Cari Pasien &amp; Riwayat Kunjungan
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- TAB 1: ANTREAN & PENDAFTARAN -->
            <div class="tab-pane fade show active" id="pane-queue" role="tabpanel">
                <div class="row g-4">
                    <!-- Kolom Kiri: Daftar Antrean Aktif -->
                    <div class="col-lg-7">
                        <div class="card clinic-card">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 px-4">
                                <div>
                                    <h5 class="mb-0 fw-bold">Antrean Aktif</h5>
                                    <small class="text-muted">Darurat di urutan teratas; sedang &amp; ringan sesuai urutan datang.</small>
                                </div>
                                <button id="refreshQueueBtn" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Muat Ulang
                                </button>
                            </div>
                            <div class="card-body p-4">
                                <div id="queueList" class="d-flex flex-column gap-3">
                                    <div class="text-center text-muted py-4">Memuat antrean...</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Pendaftaran Kunjungan Baru -->
                    <div class="col-lg-5">
                        <div class="card clinic-card">
                            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold">Daftarkan Kunjungan</h5>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#newPetModal">
                                    <i class="bi bi-plus-circle me-1"></i> Hewan Baru
                                </button>
                            </div>
                            <div class="card-body p-4">
                                <form id="visitForm">
                                    <!-- Step 1: Cari & Pilih Hewan -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small"><span class="step-num">1</span>Cari Pasien (Nama Hewan / No. HP Pemilik)</label>
                                        <div class="input-group input-group-sm mb-2">
                                            <input type="text" id="visitPetSearch" class="form-control" placeholder="Ketik nama hewan (mis. Milo) atau no. HP...">
                                            <button type="button" id="visitPetSearchBtn" class="btn btn-outline-secondary">
                                                <i class="bi bi-search"></i>
                                            </button>
                                        </div>
                                        <div id="visitPetResults" class="list-group pet-search-results small"></div>
                                        <input type="hidden" id="selectedPetId" required>
                                        <div id="selectedPetBadge" class="mt-2 d-none alert alert-success py-2 px-3 small mb-0 d-flex justify-content-between align-items-center rounded-3">
                                            <span id="selectedPetText"></span>
                                            <button type="button" class="btn-close btn-sm" id="clearSelectedPet"></button>
                                        </div>
                                    </div>

                                    <!-- Step 2: Keluhan Pemilik -->
                                    <div class="mb-3">
                                        <label for="complaintRaw" class="form-label fw-semibold small"><span class="step-num">2</span>Keluhan Pemilik</label>
                                        <textarea id="complaintRaw" class="form-control" rows="3" placeholder="Tuliskan keluhan lengkap dari pemilik hewan..." required></textarea>
                                    </div>

                                    <!-- Step 3: Bantuan AI OmniRoute -->
                                    <div class="mb-3">
                                        <button type="button" id="aiTriageBtn" class="btn btn-ai-triage w-100">
                                            <i class="bi bi-stars me-1"></i> Ringkas &amp; Usulkan Urgensi (AI OmniRoute)
                                        </button>
                                        <div id="aiFeedback" class="alert mt-2 mb-0 small d-none rounded-3"></div>
                                    </div>

                                    <!-- Step 4: Pemeriksaan Petugas Sebelum Disimpan -->
                                    <div class="mb-3">
                                        <label for="complaintSummary" class="form-label fw-semibold small"><span class="step-num">3</span>Ringkasan Keluhan (1&ndash;2 Kalimat, Bisa Diedit)</label>
                                        <textarea id="complaintSummary" class="form-control" rows="2" placeholder="Ringkasan keluhan (otomatis dari AI atau isi manual)..."></textarea>
                                    </div>

                                    <div class="mb-4">
                                        <label for="urgencySelect" class="form-label fw-semibold small"><span class="step-num">4</span>Tingkat Urgensi (Keputusan Petugas/Dokter)</label>
                                        <select id="urgencySelect" class="form-select" required>
                                            <option value="rendah">Rendah (Potong kuku, vaksin rutin, dll.)</option>
                                            <option value="sedang">Sedang (Lemas, muntah/diare, nafsu makan turun)</option>
                                            <option value="darurat">Darurat (Kejang, sesak napas, perdarahan, keracunan)</option>
                                        </select>
                                    </div>

                                    <input type="hidden" id="aiSuggestedUrgency" value="">
                                    <input type="hidden" id="aiUsedFlag" value="0">

                                    <button type="submit" id="submitVisitBtn" class="btn btn-clinic-primary w-100 py-2 fw-semibold">
                                        <i class="bi bi-check2-circle me-1"></i> Simpan ke Antrean
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: CARI PASIEN & RIWAYAT -->
            <div class="tab-pane fade" id="pane-patients" role="tabpanel">
                <div class="card clinic-card">
                    <div class="card-header bg-white py-3 px-4">
                        <div class="row align-items-center g-2">
                            <div class="col-md-6">
                                <h5 class="mb-0 fw-bold">Data Pasien Hewan</h5>
                                <small class="text-muted">Cari berdasarkan nama hewan atau nomor HP pemilik.</small>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input type="text" id="patientSearchInput" class="form-control" placeholder="Cari nama hewan (mis. Milo) atau no. HP...">
                                    <button id="patientSearchBtn" class="btn btn-clinic-primary">
                                        <i class="bi bi-search me-1"></i> Cari
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Hewan</th>
                                        <th>Jenis</th>
                                        <th>Umur</th>
                                        <th>Nama Pemilik</th>
                                        <th>No. HP Pemilik</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="patientsTableBody">
                                    <tr><td colspan="6" class="text-center text-muted py-4">Memuat data pasien...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Hewan Baru -->
    <div class="modal fade" id="newPetModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="newPetForm" class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Data Hewan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Hewan</label>
                        <input type="text" id="petName" class="form-control" placeholder="mis. Mochi" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jenis Hewan</label>
                            <input type="text" id="petSpecies" class="form-control" placeholder="Kucing / Anjing / Kelinci" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Umur</label>
                            <input type="text" id="petAge" class="form-control" placeholder="mis. 2 tahun / 6 bulan" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Pemilik</label>
                        <input type="text" id="ownerName" class="form-control" placeholder="Nama lengkap pemilik" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nomor HP Pemilik</label>
                        <input type="text" id="ownerPhone" class="form-control" placeholder="mis. 081234567890" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-clinic-primary fw-semibold">Simpan Pasien</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Riwayat Kunjungan -->
    <div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="historyModalTitle">Riwayat Kunjungan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="historyModalBody">
                    <div class="text-center text-muted py-4">Memuat riwayat...</div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
