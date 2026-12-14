<?php

// Kalau sudah login, tidak perlu daftar lagi
Auth::guest();

$errors = [];
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    // Validasi input
    if ($nama === "") {
        $errors[] = "Nama wajib diisi.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password minimal 6 karakter.";
    }

    if ($password !== $konfirmasi) {
        $errors[] = "Konfirmasi password tidak sama.";
    }

    // Kalau input valid, cek email lalu simpan
    if (empty($errors)) {

        $db = new Database();

        if ($db->findUserByEmail($email)) {

            $errors[] = "Email sudah terdaftar.";

        } else {

            // Password disimpan dalam bentuk hash, bukan teks asli
            $hash = password_hash($password, PASSWORD_DEFAULT);

            if ($db->registerUser($nama, $email, $hash)) {

                $db->close();

                Auth::setFlash("Registrasi berhasil. Silakan login.");
                Auth::redirect("auth/login");

            } else {

                $errors[] = "Registrasi gagal, coba lagi.";
            }
        }

        $db->close();
    }
}

include __DIR__ . "/../../template/auth_header.php";

?>

<h2>Registrasi</h2>

<?php foreach ($errors as $error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<form method="post" action="<?= Auth::BASE ?>/auth/register">

    <label>Nama</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>">

    <label>Email</label>
    <input type="text" name="email" value="<?= htmlspecialchars($email) ?>">

    <label>Password</label>
    <input type="password" name="password">

    <label>Konfirmasi Password</label>
    <input type="password" name="konfirmasi">

    <button type="submit">Daftar</button>

</form>

<div class="auth-link">
    Sudah punya akun?
    <a href="<?= Auth::BASE ?>/auth/login">Login</a>
</div>

<?php include __DIR__ . "/../../template/auth_footer.php"; ?>
