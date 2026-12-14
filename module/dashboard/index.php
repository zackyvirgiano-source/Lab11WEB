<?php

$user = Auth::user();

$db = new Database();

$totalArtikel = $db->countArtikel();
$terbaru = $db->getLatestArtikel(5);

$totalUser = Auth::isAdmin() ? $db->countUsers() : null;

$db->close();

?>

<h2>Dashboard</h2>

<p>
    Selamat datang, <strong><?= htmlspecialchars($user["nama"]) ?></strong>
    (role: <?= htmlspecialchars($user["role"]) ?>).
</p>

<div class="cards">

    <div class="card">
        <span>Total Artikel</span>
        <strong><?= $totalArtikel ?></strong>
    </div>

    <?php if ($totalUser !== null): ?>
    <div class="card">
        <span>Total Pengguna</span>
        <strong><?= $totalUser ?></strong>
    </div>
    <?php endif; ?>

</div>

<h3>Artikel Terbaru</h3>

<table>

    <tr>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Status</th>
    </tr>

    <?php if (empty($terbaru)): ?>

    <tr>
        <td colspan="3">Belum ada artikel.</td>
    </tr>

    <?php endif; ?>

    <?php foreach ($terbaru as $data): ?>

    <tr>
        <td><?= htmlspecialchars($data["judul"]) ?></td>
        <td><?= htmlspecialchars($data["kategori"]) ?></td>
        <td><?= htmlspecialchars($data["status"]) ?></td>
    </tr>

    <?php endforeach; ?>

</table>
