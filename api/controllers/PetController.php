<?php
/**
 * Controller data hewan pasien dan riwayat kunjungannya.
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../helpers.php';

class PetController
{
    /**
     * GET /api/pets?q=...
     * Mencari pasien berdasarkan nama hewan atau nomor HP pemilik.
     */
    public static function index(): never
    {
        requireAuth();
        $q = cleanString($_GET['q'] ?? '');
        $pdo = getDbConnection();

        if ($q !== '') {
            $like = '%' . $q . '%';
            $stmt = $pdo->prepare(
                'SELECT id, name, species, age, owner_name, owner_phone, created_at
                 FROM pets
                 WHERE name LIKE :q_name OR owner_phone LIKE :q_phone
                 ORDER BY name ASC, id DESC
                 LIMIT 100'
            );
            $stmt->execute([
                'q_name'  => $like,
                'q_phone' => $like,
            ]);
        } else {
            $stmt = $pdo->query(
                'SELECT id, name, species, age, owner_name, owner_phone, created_at
                 FROM pets
                 ORDER BY id DESC
                 LIMIT 100'
            );
        }

        sendJson(200, [
            'success' => true,
            'data'    => $stmt->fetchAll(),
        ]);
    }

    /**
     * POST /api/pets
     * Mendaftarkan data hewan baru beserta pemiliknya.
     */
    public static function store(): never
    {
        requireAuth();
        $body = getJsonBody();

        $name       = cleanString($body['name'] ?? '');
        $species    = cleanString($body['species'] ?? '');
        $age        = cleanString($body['age'] ?? '');
        $ownerName  = cleanString($body['owner_name'] ?? '');
        $ownerPhone = cleanString($body['owner_phone'] ?? '');

        if ($name === '' || $species === '' || $age === '' || $ownerName === '' || $ownerPhone === '') {
            sendJson(422, [
                'success' => false,
                'message' => 'Semua field hewan wajib diisi (nama hewan, jenis, umur, nama pemilik, dan nomor HP pemilik).',
            ]);
        }

        if (!preg_match('/^[0-9+\-\s]{8,20}$/', $ownerPhone)) {
            sendJson(422, [
                'success' => false,
                'message' => 'Format nomor HP pemilik tidak valid.',
            ]);
        }

        $pdo = getDbConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO pets (name, species, age, owner_name, owner_phone)
             VALUES (:name, :species, :age, :owner_name, :owner_phone)'
        );
        $stmt->execute([
            'name'        => $name,
            'species'     => $species,
            'age'         => $age,
            'owner_name'  => $ownerName,
            'owner_phone' => $ownerPhone,
        ]);

        $newId = (int)$pdo->lastInsertId();
        $fetch = $pdo->prepare('SELECT id, name, species, age, owner_name, owner_phone, created_at FROM pets WHERE id = :id');
        $fetch->execute(['id' => $newId]);

        sendJson(201, [
            'success' => true,
            'message' => 'Data hewan berhasil disimpan.',
            'data'    => $fetch->fetch(),
        ]);
    }

    /**
     * GET /api/pets/{id}/visits
     * Melihat detail hewan dan riwayat kunjungannya (tanggal, keluhan, status akhir).
     */
    public static function visits(int $petId): never
    {
        requireAuth();
        $pdo = getDbConnection();

        $petStmt = $pdo->prepare('SELECT id, name, species, age, owner_name, owner_phone, created_at FROM pets WHERE id = :id LIMIT 1');
        $petStmt->execute(['id' => $petId]);
        $pet = $petStmt->fetch();

        if (!$pet) {
            sendJson(404, [
                'success' => false,
                'message' => 'Data hewan tidak ditemukan.',
            ]);
        }

        $visitStmt = $pdo->prepare(
            'SELECT v.id, v.visit_date, v.complaint_raw, v.complaint_summary, v.urgency, v.ai_suggested_urgency, v.ai_used, v.status, u.full_name AS registered_by_name
             FROM visits v
             LEFT JOIN users u ON u.id = v.registered_by
             WHERE v.pet_id = :pet_id
             ORDER BY v.visit_date DESC, v.id DESC'
        );
        $visitStmt->execute(['pet_id' => $petId]);

        sendJson(200, [
            'success' => true,
            'data'    => [
                'pet'    => $pet,
                'visits' => $visitStmt->fetchAll(),
            ],
        ]);
    }
}
