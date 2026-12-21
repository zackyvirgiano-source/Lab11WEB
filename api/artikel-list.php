<?php
// Endpoint khusus daftar artikel: pencarian + pagination (Praktikum 13).
ob_start();
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';
ob_clean();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function artikelListResponse($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (!Auth::check()) {
    artikelListResponse(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    artikelListResponse(405, ['success' => false, 'message' => 'Method tidak diizinkan.']);
}

$keyword = trim((string)($_GET['q'] ?? ''));
$pageRaw = $_GET['page'] ?? '1';
$perPageRaw = $_GET['per_page'] ?? '10';
if (!preg_match('/^\d+$/', (string)$pageRaw) || !preg_match('/^\d+$/', (string)$perPageRaw)) {
    artikelListResponse(400, ['success' => false, 'message' => 'Nomor halaman atau jumlah data tidak valid.']);
}
$page = max(1, (int)$pageRaw);
$perPage = (int)$perPageRaw;
if (!in_array($perPage, [5, 10, 20], true)) {
    $perPage = 10;
}
if (mb_strlen($keyword) > 100) {
    artikelListResponse(400, ['success' => false, 'message' => 'Kata pencarian maksimal 100 karakter.']);
}

$db = null;
try {
    $db = new Database();
    $result = $db->getArtikelPaginated($keyword, $page, $perPage);
    $totalPages = $result['total_pages'];

    // Jika halaman yang diminta di luar rentang, kembalikan data kosong dan metadata yang konsisten.
    if ($totalPages > 0 && $page > $totalPages) {
        $result = $db->getArtikelPaginated($keyword, $totalPages, $perPage);
    }
    artikelListResponse(200, [
        'success' => true,
        'data' => $result['data'],
        'pagination' => [
            'current_page' => $result['current_page'],
            'per_page' => $result['per_page'],
            'total' => $result['total'],
            'total_pages' => $result['total_pages']
        ]
    ]);
} catch (Throwable $e) {
    error_log('API artikel-list: ' . $e->getMessage());
    artikelListResponse(500, ['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data artikel.']);
} finally {
    if ($db instanceof Database) {
        $db->close();
    }
}
