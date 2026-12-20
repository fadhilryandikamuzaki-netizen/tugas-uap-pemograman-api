<?php
require_once __DIR__ . '/../api/helpers.php';
startAppSession();
if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas — Klinik Hewan</title>
    <link rel="icon" type="image/jpeg" href="assets/img/logo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="login-bg d-flex align-items-center justify-content-center min-vh-100 py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <img src="assets/img/logo.jpg" alt="Logo Klinik Hewan" class="clinic-logo-login mb-3">
                            <h4 class="fw-bold mb-1">Klinik Hewan</h4>
                            <p class="text-muted small mb-0">Sistem Antrean &amp; Triase AI (Khusus Petugas)</p>
                        </div>

                        <div id="loginAlert" class="alert alert-danger d-none small rounded-3" role="alert"></div>

                        <form id="loginForm">
                            <div class="mb-3">
                                <label for="username" class="form-label small fw-semibold">Nama Pengguna</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="username" name="username" placeholder="mis. carol" required autofocus>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required>
                                </div>
                            </div>
                            <button type="submit" id="loginBtn" class="btn btn-clinic-primary w-100 py-2 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                            </button>
                        </form>

                        <hr class="my-4">
                        <div class="small text-muted">
                            <div class="fw-semibold mb-2 text-dark">Akun Demo (klik untuk isi otomatis):</div>
                            <div class="d-flex flex-column gap-2">
                                <div class="demo-cred-btn d-flex justify-content-between align-items-center" onclick="fillDemo('carol', 'CarolKlinik#26')">
                                    <span><code>carol</code> / <code>CarolKlinik#26</code></span>
                                    <span class="badge bg-secondary">Petugas</span>
                                </div>
                                <div class="demo-cred-btn d-flex justify-content-between align-items-center" onclick="fillDemo('steve', 'SteveDokter#26')">
                                    <span><code>steve</code> / <code>SteveDokter#26</code></span>
                                    <span class="badge bg-success">Dokter</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const apiBase = window.location.pathname.includes('/public/')
            ? window.location.pathname.split('/public/')[0] + '/api'
            : '/api';

        function fillDemo(user, pass) {
            document.getElementById('username').value = user;
            document.getElementById('password').value = pass;
        }

        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const alertBox = document.getElementById('loginAlert');
            const btn = document.getElementById('loginBtn');
            alertBox.classList.add('d-none');
            btn.disabled = true;

            try {
                const res = await fetch(`${apiBase}/auth/login`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        username: document.getElementById('username').value.trim(),
                        password: document.getElementById('password').value
                    })
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    alertBox.textContent = json.message || 'Gagal login.';
                    alertBox.classList.remove('d-none');
                    return;
                }
                window.location.href = 'index.php';
            } catch (err) {
                alertBox.textContent = 'Tidak dapat terhubung ke server.';
                alertBox.classList.remove('d-none');
            } finally {
                btn.disabled = false;
            }
        });
    </script>
</body>
</html>
