<?php
/**
 * Controller AI Triage melalui OmniRoute (sisi server).
 * API Key hanya dibaca di server dan tidak pernah dikirim ke browser.
 */

require_once __DIR__ . '/../../config/env.php';
require_once __DIR__ . '/../helpers.php';

class AiController
{
    /**
     * POST /api/ai/triage
     * Meringkas keluhan pemilik (1-2 kalimat) dan mengusulkan tingkat urgensi.
     * Dilarang memberi diagnosis atau menyebut obat.
     */
    public static function triage(): never
    {
        requireAuth();
        $body = getJsonBody();
        $complaint = cleanString($body['complaint'] ?? '');

        if (mb_strlen($complaint) < 5) {
            sendJson(422, [
                'success' => false,
                'message' => 'Tuliskan keluhan pemilik terlebih dahulu (minimal 5 karakter).',
            ]);
        }

        $aiConfig = getAiConfig();
        $apiKey   = trim((string)$aiConfig['api_key']);
        $model    = trim((string)$aiConfig['model']);
        $endpoint = trim((string)$aiConfig['endpoint']);
        $timeout  = max(5, (int)$aiConfig['timeout']);

        if ($apiKey === '' || $apiKey === 'ISI_API_KEY_DISINI' || $model === '' || $model === 'ISI_NAMA_MODEL_DISINI') {
            sendJson(503, [
                'success'         => false,
                'fallback_manual' => true,
                'message'         => 'Konfigurasi API Key atau model OmniRoute belum diisi di server. Silakan isi ringkasan dan pilih urgensi secara manual.',
            ]);
        }

        if (!function_exists('curl_init')) {
            sendJson(503, [
                'success'         => false,
                'fallback_manual' => true,
                'message'         => 'Ekstensi cURL PHP belum aktif. Silakan isi ringkasan dan pilih urgensi secara manual.',
            ]);
        }

        $systemPrompt = implode("\n", [
            'Anda adalah asisten triase resepsionis di klinik hewan.',
            'Tugas Anda HANYA:',
            '1. Meringkas keluhan pemilik hewan menjadi 1 hingga 2 kalimat singkat dan jelas dalam bahasa Indonesia.',
            '2. Mengusulkan tingkat urgensi: "rendah", "sedang", atau "darurat".',
            '   - "darurat": kejang, sesak napas berat, perdarahan hebat, tidak sadar, keracunan akut, trauma berat.',
            '   - "sedang": muntah/diare berulang, demam, lemas, nafsu makan turun sejak kemarin, luka ringan-sedang.',
            '   - "rendah": potong kuku, grooming, vaksinasi rutin, kontrol sehat.',
            'ATURAN KETAT:',
            '- DILARANG memberi diagnosis penyakit.',
            '- DILARANG menyebut nama obat, vitamin, atau dosis apapun.',
            '- Balas HANYA dalam format JSON valid tanpa teks tambahan: {"summary":"...","urgency":"rendah|sedang|darurat"}',
        ]);

        $payload = json_encode([
            'model'       => $model,
            'temperature' => 0.2,
            'messages'    => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => 'Keluhan pemilik: ' . $complaint],
            ],
        ], JSON_UNESCAPED_UNICODE);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey,
            ],
        ]);

        $rawResponse = curl_exec($ch);
        $curlError   = curl_error($ch);
        $httpCode    = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($rawResponse === false || $curlError !== '' || $httpCode < 200 || $httpCode >= 300) {
            sendJson(502, [
                'success'         => false,
                'fallback_manual' => true,
                'message'         => 'AI OmniRoute sedang tidak dapat dihubungi atau lambat. Pendaftaran tetap bisa dilanjutkan secara manual.',
            ]);
        }

        $decoded = json_decode($rawResponse, true);
        $content = $decoded['choices'][0]['message']['content'] ?? '';

        if (!is_string($content) || trim($content) === '') {
            sendJson(502, [
                'success'         => false,
                'fallback_manual' => true,
                'message'         => 'Respons AI kosong atau tidak sesuai format. Silakan isi manual.',
            ]);
        }

        // Bersihkan kemungkinan markdown fence ```json ... ```
        $cleaned = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($content));
        $parsed  = json_decode(trim((string)$cleaned), true);

        if (!is_array($parsed) || empty($parsed['summary']) || empty($parsed['urgency'])) {
            sendJson(502, [
                'success'         => false,
                'fallback_manual' => true,
                'message'         => 'Keluaran AI tidak dapat dibaca. Silakan isi ringkasan dan pilih urgensi secara manual.',
            ]);
        }

        $urgency = strtolower(trim((string)$parsed['urgency']));
        if (!in_array($urgency, ['rendah', 'sedang', 'darurat'], true)) {
            $urgency = 'sedang';
        }

        sendJson(200, [
            'success' => true,
            'message' => 'Usulan AI berhasil dibuat. Silakan periksa sebelum menyimpan.',
            'data'    => [
                'summary' => trim((string)$parsed['summary']),
                'urgency' => $urgency,
            ],
        ]);
    }
}
