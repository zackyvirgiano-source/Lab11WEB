<?php

$sesi = Auth::user();

$db = new Database();
$user = $db->findUserById($sesi["id"]);

$errorsProfil = [];
$errorsPassword = [];
$sukses = Auth::getFlash();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $aksi = $_POST["aksi"] ?? "";

    // ---- Ubah nama dan email ----
    if ($aksi === "profil") {

        $nama = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($nama === "") {
            $errorsProfil[] = "Nama wajib diisi.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorsProfil[] = "Format email tidak valid.";
        }

        // Email baru tidak boleh dipakai pengguna lain
        $lain = $db->findUserByEmail($email);

        if ($lain && (int)$lain["id"] !== (int)$user["id"]) {
            $errorsProfil[] = "Email sudah dipakai pengguna lain.";
        }

        if (empty($errorsProfil)) {

            $db->updateProfile($user["id"], $nama, $email);

            // Perbarui data di session
            $_SESSION["user"]["nama"] = $nama;
            $_SESSION["user"]["email"] = $email;

            $db->close();

            Auth::setFlash("Profil berhasil diperbarui.");
            Auth::redirect("profil/index");
        }

        $user["nama"] = $nama;
        $user["email"] = $email;
    }

    // ---- Ubah password ----
    if ($aksi === "password") {

        $lama = $_POST["password_lama"] ?? "";
        $baru = $_POST["password_baru"] ?? "";
        $konfirmasi = $_POST["konfirmasi"] ?? "";

        if (!password_verify($lama, $user["password_hash"])) {
            $errorsPassword[] = "Password lama salah.";
        }

        if (strlen($baru) < 6) {
            $errorsPassword[] = "Password baru minimal 6 karakter.";
        }

        if ($baru !== $konfirmasi) {
            $errorsPassword[] = "Konfirmasi password tidak sama.";
        }

        if (empty($errorsPassword)) {

            $db->updatePassword(
                $user["id"],
                password_hash($baru, PASSWORD_DEFAULT)
            );

            $db->close();

            Auth::setFlash("Password berhasil diubah.");
            Auth::redirect("profil/index");
        }
    }
}

$db->close();

?>

<h2>Profil Saya</h2>

<?php if ($sukses !== ""): ?>
    <div class="success"><?= htmlspecialchars($sukses) ?></div>
<?php endif; ?>

<div class="panel">

    <h3>Data Akun</h3>

    <?php foreach ($errorsProfil as $error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>

    <form method="post" action="<?= Auth::BASE ?>/profil/index">

        <input type="hidden" name="aksi" value="profil">

        <label>Nama</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($user["nama"]) ?>">

        <label>Email</label>
        <input type="text" name="email" value="<?= htmlspecialchars($user["email"]) ?>">

        <label>Role</label>
        <input type="text" value="<?= htmlspecialchars($user["role"]) ?>" disabled>

        <button type="submit">Simpan Profil</button>

    </form>

</div>

<div class="panel">

    <h3>Ubah Password</h3>

    <?php foreach ($errorsPassword as $error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>

    <form method="post" action="<?= Auth::BASE ?>/profil/index">

        <input type="hidden" name="aksi" value="password">

        <label>Password Lama</label>
        <input type="password" name="password_lama">

        <label>Password Baru</label>
        <input type="password" name="password_baru">

        <label>Konfirmasi Password Baru</label>
        <input type="password" name="konfirmasi">

        <button type="submit">Ubah Password</button>

    </form>

</div>
