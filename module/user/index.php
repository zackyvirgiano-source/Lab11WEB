<?php

// Halaman ini hanya untuk admin (dicek juga di index.php)
Auth::requireRole("admin");

$db = new Database();
$pesan = Auth::getFlash();
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $role = $_POST["role"] ?? "";

    if (!$id || !in_array($role, ["user", "admin"], true)) {

        $error = "Data tidak valid.";

    } elseif ($id === Auth::user()["id"]) {

        // Mencegah admin menurunkan role dirinya sendiri
        $error = "Anda tidak dapat mengubah role akun sendiri.";

    } else {

        $db->updateRole($id, $role);
        $db->close();

        Auth::setFlash("Role pengguna berhasil diubah.");
        Auth::redirect("user/index");
    }
}

$users = $db->getAllUsers();
$db->close();

?>

<h2>Kelola Pengguna</h2>

<?php if ($pesan !== ""): ?>
    <div class="success"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<?php if ($error !== ""): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<table>

    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
        <th>Terdaftar</th>
        <th>Ubah Role</th>
    </tr>

    <?php $no = 1; ?>

    <?php foreach ($users as $u): ?>

    <tr>

        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($u["nama"]) ?></td>
        <td><?= htmlspecialchars($u["email"]) ?></td>
        <td><?= htmlspecialchars($u["role"]) ?></td>
        <td><?= htmlspecialchars($u["created_at"]) ?></td>

        <td>
            <?php if ((int)$u["id"] === Auth::user()["id"]): ?>

                (akun Anda)

            <?php else: ?>

                <form method="post" action="<?= Auth::BASE ?>/user/index" class="inline">

                    <input type="hidden" name="id" value="<?= (int)$u["id"] ?>">

                    <select name="role">
                        <option value="user" <?= $u["role"] === "user" ? "selected" : "" ?>>user</option>
                        <option value="admin" <?= $u["role"] === "admin" ? "selected" : "" ?>>admin</option>
                    </select>

                    <button type="submit">Simpan</button>

                </form>

            <?php endif; ?>
        </td>

    </tr>

    <?php endforeach; ?>

</table>
