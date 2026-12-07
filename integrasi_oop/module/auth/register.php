
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Nama dan email yang valid wajib diisi.";

    } elseif (strlen($password) < 8) {

        $pesan = "Password minimal 8 karakter.";

    } elseif ($password !== $konfirmasi) {

        $pesan = "Konfirmasi password tidak sama.";

    } else {

        try {

            $db = new Database();

            $user = $db->findUserByEmail($email);

            if ($user) {

                $pesan = "Email sudah terdaftar.";

            } else {

                $hash = password_hash($password, PASSWORD_DEFAULT);

                if ($db->registerUser($nama, $email, $hash)) {

                    $pesan = "Registrasi berhasil. Silakan login.";

                } else {

                    $pesan = "Registrasi gagal. Silakan coba lagi.";

                }
            }

        } catch (Throwable $e) {

            $pesan = "ERROR: " . $e->getMessage();

        }
    }
}

?>

<h2>Registrasi Pengguna</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<form method="post">

    <label>Nama</label><br>
    <input type="text" name="nama" required>

    <br><br>

    <label>Email</label><br>
    <input type="email" name="email" required>

    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" minlength="8" required>

    <br><br>

    <label>Konfirmasi Password</label><br>
    <input type="password" name="konfirmasi" minlength="8" required>

    <br><br>

    <button type="submit">Daftar</button>

</form>

<p>
    <a href="/lab10_php_oop/integrasi_oop/auth/login">
        Sudah punya akun? Login
    </a>
</p>
