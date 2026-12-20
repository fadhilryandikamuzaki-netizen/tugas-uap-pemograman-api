<?php
/**
 * Controller kunjungan & antrean klinik hewan.
 * Catatan penting:
 * 1. Urutan antrean: 'darurat' paling atas; selain darurat ('sedang' & 'rendah') tetap urutan datang (FIFO).
 * 2. Kunjungan dengan status 'selesai' atau 'batal' tidak tampil di antrean aktif, namun tetap ada di riwayat.
 * 3. Tidak ada fitur hapus kunjungan; kesalahan input ditandai 'batal'.
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../helpers.php';

class VisitController
{
    private const VALID_URGENCIES = ['rendah', 'sedang', 'darurat'];
    private const VALID_STATUSES  = ['menunggu', 'diperiksa', 'selesai', 'batal'];

    /**
     * GET /api/visits/queue
     * Mengambil daftar antrean aktif ('menunggu' dan 'diperiksa').
     */
    public static function queue(): never
    {
        requireAuth();
        $pdo = getDbConnection();

        $sql = "SELECT
                    v.id,
                    v.pet_id,
                    v.complaint_raw,
                    v.complaint_summary,
                    v.urgency,
                    v.ai_suggested_urgency,
                    v.ai_used,
                    v.status,
                    v.visit_date,
                    p.name AS pet_name,
                    p.species,
                    p.age,
                    p.owner_name,
                    p.owner_phone
                FROM visits v
                INNER JOIN pets p ON p.id = v.pet_id
                WHERE v.status IN ('menunggu', 'diperiksa')
                ORDER BY (CASE WHEN v.urgency = 'darurat' THEN 0 ELSE 1 END) ASC,
                         v.visit_date ASC,
                         v.id ASC";

        $stmt = $pdo->query($sql);

        sendJson(200, [
            'success' => true,
            'data'    => $stmt->fetchAll(),
        ]);
    }

    /**
     * POST /api/visits
     * Mendaftarkan kunjungan baru ke antrean.
     */
    public static function store(): never
    {
        $user = requireAuth();
        $body = getJsonBody();

        $petId              = (int)($body['pet_id'] ?? 0);
        $complaintRaw       = cleanString($body['complaint_raw'] ?? '');
        $complaintSummary   = cleanString($body['complaint_summary'] ?? '');
        $urgency            = cleanString($body['urgency'] ?? 'rendah');
        $aiSuggestedUrgency = cleanString($body['ai_suggested_urgency'] ?? '');
        $aiUsed             = !empty($body['ai_used']) ? 1 : 0;

        if ($petId <= 0 || $complaintRaw === '') {
            sendJson(422, [
                'success' => false,
                'message' => 'Pasien hewan dan keluhan wajib diisi.',
            ]);
        }

        if (!in_array($urgency, self::VALID_URGENCIES, true)) {
            sendJson(422, [
                'success' => false,
                'message' => 'Tingkat urgensi harus salah satu dari: rendah, sedang, darurat.',
            ]);
        }

        if ($aiSuggestedUrgency !== '' && !in_array($aiSuggestedUrgency, self::VALID_URGENCIES, true)) {
            $aiSuggestedUrgency = null;
        } elseif ($aiSuggestedUrgency === '') {
            $aiSuggestedUrgency = null;
        }

        if ($complaintSummary === '') {
            $complaintSummary = mb_substr($complaintRaw, 0, 200);
        }

        $pdo = getDbConnection();
        $petCheck = $pdo->prepare('SELECT id FROM pets WHERE id = :id LIMIT 1');
        $petCheck->execute(['id' => $petId]);
        if (!$petCheck->fetch()) {
            sendJson(404, [
                'success' => false,
                'message' => 'Data hewan tidak ditemukan.',
            ]);
        }

        $stmt = $pdo->prepare(
            'INSERT INTO visits (pet_id, registered_by, complaint_raw, complaint_summary, urgency, ai_suggested_urgency, ai_used, status)
             VALUES (:pet_id, :registered_by, :complaint_raw, :complaint_summary, :urgency, :ai_suggested_urgency, :ai_used, :status)'
        );
        $stmt->execute([
            'pet_id'               => $petId,
            'registered_by'        => $user['id'],
            'complaint_raw'        => $complaintRaw,
            'complaint_summary'    => $complaintSummary,
            'urgency'              => $urgency,
            'ai_suggested_urgency' => $aiSuggestedUrgency,
            'ai_used'              => $aiUsed,
            'status'               => 'menunggu',
        ]);

        $newId = (int)$pdo->lastInsertId();
        $fetch = $pdo->prepare(
            'SELECT v.*, p.name AS pet_name, p.species, p.owner_name, p.owner_phone
             FROM visits v
             INNER JOIN pets p ON p.id = v.pet_id
             WHERE v.id = :id'
        );
        $fetch->execute(['id' => $newId]);

        sendJson(201, [
            'success' => true,
            'message' => 'Kunjungan berhasil didaftarkan ke antrean.',
            'data'    => $fetch->fetch(),
        ]);
    }

    /**
     * PATCH /api/visits/{id}/status
     * Mengubah status kunjungan (menunggu, diperiksa, selesai, batal).
     */
    public static function updateStatus(int $visitId): never
    {
        requireAuth();
        $body = getJsonBody();
        $status = cleanString($body['status'] ?? '');

        if (!in_array($status, self::VALID_STATUSES, true)) {
            sendJson(422, [
                'success' => false,
                'message' => 'Status tidak valid. Pilihan: menunggu, diperiksa, selesai, batal.',
            ]);
        }

        $pdo = getDbConnection();
        $check = $pdo->prepare('SELECT id, status FROM visits WHERE id = :id LIMIT 1');
        $check->execute(['id' => $visitId]);
        $visit = $check->fetch();

        if (!$visit) {
            sendJson(404, [
                'success' => false,
                'message' => 'Data kunjungan tidak ditemukan.',
            ]);
        }

        $stmt = $pdo->prepare('UPDATE visits SET status = :status WHERE id = :id');
        $stmt->execute([
            'status' => $status,
            'id'     => $visitId,
        ]);

        sendJson(200, [
            'success' => true,
            'message' => 'Status kunjungan berhasil diperbarui menjadi "' . $status . '".',
            'data'    => [
                'id'     => $visitId,
                'status' => $status,
            ],
        ]);
    }
}
