<?php
require_once __DIR__ . '/../../class/Database.php';

$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
if ($baseUrl === '' || $baseUrl === '.') {
    $baseUrl = '';
}
$apiUrl = $baseUrl . '/api/artikel-list.php';
$assetUrl = $baseUrl . '/assets/js/artikel-list.js';
?>

<section class="panel" style="background:#fff;padding:20px;border-radius:10px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
        <h2 style="margin:0;">Daftar Artikel</h2>
        <a href="<?= htmlspecialchars($baseUrl . '/artikel/tambah', ENT_QUOTES, 'UTF-8') ?>" class="btn">Tambah Artikel</a>
    </div>

    <div style="margin:18px 0 10px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <label for="keyword-artikel">Cari artikel</label>
        <input type="search" id="keyword-artikel" placeholder="Cari judul, kategori, atau isi..." autocomplete="off"
               style="min-width:240px;max-width:100%;padding:9px;border:1px solid #bbb;border-radius:6px;">
        <label for="jumlah-artikel">Data per halaman</label>
        <select id="jumlah-artikel" style="padding:9px;border:1px solid #bbb;border-radius:6px;">
            <option value="5">5</option>
            <option value="10" selected>10</option>
            <option value="20">20</option>
        </select>
    </div>

    <p id="status-artikel" role="status" aria-live="polite">Memuat data...</p>
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr>
                    <th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody id="daftar-artikel-paginated">
                <tr><td colspan="5">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
    <nav id="pagination-artikel" aria-label="Navigasi halaman artikel" style="display:flex;align-items:center;gap:10px;margin-top:16px;flex-wrap:wrap;"></nav>
</section>

<script>
    window.ARTIKEL_LIST_CONFIG = {
        apiUrl: <?= json_encode($apiUrl, JSON_UNESCAPED_SLASHES) ?>,
        baseUrl: <?= json_encode($baseUrl, JSON_UNESCAPED_SLASHES) ?>,
        isAdmin: <?= Auth::isAdmin() ? 'true' : 'false' ?>
    };
</script>
<script src="<?= htmlspecialchars($assetUrl, ENT_QUOTES, 'UTF-8') ?>" defer></script>
