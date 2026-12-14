<?php
// Token CSRF untuk request yang mengubah data.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<h2>Demo Integrasi REST API</h2>
<p>Halaman ini mengambil daftar artikel melalui Fetch API. Tambahkan artikel tanpa memuat ulang halaman.</p>

<div class="panel" style="max-width: 650px;">
    <h3>Tambah Artikel melalui API</h3>
    <form id="form-artikel-api">
        <label for="judul-api">Judul</label>
        <input type="text" id="judul-api" maxlength="200" required>

        <label for="kategori-api">Kategori</label>
        <input type="text" id="kategori-api" maxlength="100" required>

        <label for="status-api">Status</label>
        <select id="status-api" required>
            <option value="Draft">Draft</option>
            <option value="Publikasi">Publikasi</option>
        </select>

        <label for="isi-api">Isi Artikel</label>
        <textarea id="isi-api" rows="5" required></textarea>

        <button type="submit">Simpan melalui Fetch</button>
    </form>
    <p id="pesan-api" aria-live="polite"></p>
</div>

<h3>Daftar Artikel dari API</h3>
<p><button type="button" id="muat-ulang-api">Muat Ulang Data</button></p>
<div id="daftar-artikel-api" aria-live="polite">Data akan dimuat...</div>

<meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
<script src="/lab12_oop/assets/js/artikel-api.js" defer></script>
