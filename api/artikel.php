<?php
// Endpoint REST API artikel: GET, POST, PUT/PATCH, dan DELETE.
ob_start();
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

// Hapus output tak sengaja dari file include agar respons tetap JSON murni.
ob_clean();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function apiResponse($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function readJsonInput()
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        apiResponse(400, ['success' => false, 'message' => 'Format JSON tidak valid.']);
    }
    return $data;
}

function requireApiLogin()
{
    if (!Auth::check()) {
        apiResponse(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
    }
}

function requireCsrf()
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        apiResponse(403, ['success' => false, 'message' => 'Token keamanan tidak valid. Muat ulang halaman.']);
    }
}

function validateArticle($data, $partial = false)
{
    $fields = ['judul', 'kategori', 'status', 'isi'];
    $clean = [];
    foreach ($fields as $field) {
        if ($partial && !array_key_exists($field, $data)) {
            continue;
        }
        $value = trim((string)($data[$field] ?? ''));
        if ($value === '') {
            apiResponse(400, ['success' => false, 'message' => 'Field judul, kategori, status, dan isi wajib diisi.']);
        }
        $clean[$field] = $value;
    }
    if (!$partial && count($clean) !== 4) {
        apiResponse(400, ['success' => false, 'message' => 'Data artikel belum lengkap.']);
    }
    if (isset($clean['status']) && !in_array($clean['status'], ['Draft', 'Publikasi'], true)) {
        apiResponse(400, ['success' => false, 'message' => 'Status artikel tidak valid.']);
    }
    if (isset($clean['judul']) && mb_strlen($clean['judul']) > 200) {
        apiResponse(400, ['success' => false, 'message' => 'Judul maksimal 200 karakter.']);
    }
    if (isset($clean['kategori']) && mb_strlen($clean['kategori']) > 100) {
        apiResponse(400, ['success' => false, 'message' => 'Kategori maksimal 100 karakter.']);
    }
    return $clean;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$db = null;

try {
    $db = new Database();

    if ($method === 'GET') {
        $data = $db->getArtikelForApi();
        apiResponse(200, ['success' => true, 'data' => $data]);
    }

    if (!in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
        header('Allow: GET, POST, PUT, PATCH, DELETE');
        apiResponse(405, ['success' => false, 'message' => 'Method tidak diizinkan.']);
    }

    requireApiLogin();
    requireCsrf();

    if ($method === 'POST') {
        $data = validateArticle(readJsonInput());
        $id = $db->createArtikelForApi($data['judul'], $data['kategori'], $data['status'], $data['isi']);
        if ($id === false) {
            apiResponse(500, ['success' => false, 'message' => 'Gagal menyimpan artikel.']);
        }
        apiResponse(201, ['success' => true, 'message' => 'Artikel berhasil ditambahkan.', 'id' => $id]);
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        apiResponse(400, ['success' => false, 'message' => 'ID artikel tidak valid.']);
    }

    if ($method === 'DELETE') {
        if (!Auth::isAdmin()) {
            apiResponse(403, ['success' => false, 'message' => 'Hanya admin yang dapat menghapus artikel.']);
        }
        $deleted = $db->deleteArtikelForApi($id);
        if ($deleted === false) {
            apiResponse(500, ['success' => false, 'message' => 'Gagal menghapus artikel.']);
        }
        if ($deleted === 0) {
            apiResponse(404, ['success' => false, 'message' => 'Artikel tidak ditemukan.']);
        }
        apiResponse(200, ['success' => true, 'message' => 'Artikel berhasil dihapus.']);
    }

    $input = readJsonInput();
    if ($method === 'PUT') {
        $data = validateArticle($input);
    } else {
        $data = validateArticle($input, true);
        if (!$data) {
            apiResponse(400, ['success' => false, 'message' => 'Tidak ada data yang diperbarui.']);
        }
        // PATCH membaca data lama agar kolom yang tidak dikirim tetap dipertahankan.
        $lama = null;
        foreach ($db->getArtikelForApi() as $artikel) {
            if ((int)$artikel['id'] === $id) {
                $lama = $artikel;
                break;
            }
        }
        if (!$lama) {
            apiResponse(404, ['success' => false, 'message' => 'Artikel tidak ditemukan.']);
        }
        $data = array_merge([
            'judul' => $lama['judul'], 'kategori' => $lama['kategori'],
            'status' => $lama['status'], 'isi' => $lama['isi']
        ], $data);
    }

    $updated = $db->updateArtikelForApi($id, $data['judul'], $data['kategori'], $data['status'], $data['isi']);
    if ($updated === false) {
        apiResponse(500, ['success' => false, 'message' => 'Gagal memperbarui artikel.']);
    }
    apiResponse(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui.']);

} catch (Throwable $e) {
    error_log('API artikel: ' . $e->getMessage());
    apiResponse(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server atau database.']);
} finally {
    if ($db instanceof Database) {
        $db->close();
    }
}
