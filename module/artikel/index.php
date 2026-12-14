<?php

require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$artikel = $db->getAllArtikel();

?>

<h2>Daftar Artikel</h2>

<a href="/lab12_oop/artikel/tambah">
    <button>Tambah Artikel</button>
</a>

<br><br>

<table>

    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>

    <?php foreach ($artikel as $data): ?>

    <tr>

        <td><?= $no++ ?></td>

        <td><?= htmlspecialchars($data["judul"]) ?></td>

        <td><?= htmlspecialchars($data["kategori"]) ?></td>

        <td><?= htmlspecialchars($data["status"]) ?></td>

        <td>

            <a href="/lab12_oop/artikel/ubah?id=<?= $data['id'] ?>">
                Ubah
            </a>

            <?php if (Auth::isAdmin()): ?>

            |

            <a href="/lab12_oop/artikel/hapus?id=<?= $data['id'] ?>"
               onclick="return confirm('Yakin ingin menghapus artikel?')">
                Hapus
            </a>

            <?php endif; ?>

        </td>

    </tr>

    <?php endforeach; ?>

</table>

<?php $db->close(); ?>
