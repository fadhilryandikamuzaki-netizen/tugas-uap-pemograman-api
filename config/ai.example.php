<?php
/**
 * Contoh file konfigurasi AI OmniRoute.
 * Salin file ini menjadi `config/ai.local.php` (atau gunakan `.env`)
 * lalu isi `api_key` dan `model` sesuai yang diberikan di ruang ujian.
 *
 * PENTING: File `config/ai.local.php` dan `.env` diabaikan oleh .gitignore
 * agar API key tidak ikut dikumpulkan atau terekspos ke browser.
 */

return [
    'endpoint' => 'https://omni.ib-center.com/v1/chat/completions',
    'api_key'  => 'ISI_API_KEY_DISINI',
    'model'    => 'ISI_NAMA_MODEL_DISINI',
    'timeout'  => 15, // detik
];
