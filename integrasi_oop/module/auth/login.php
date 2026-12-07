
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {

        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["user"] = [
                "id" => (int) $user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];

            header("Location: /lab10_php_oop/integrasi_oop/dashboard/index");
            exit;

        } else {

            $pesan = "Email atau password tidak sesuai.";

        }

    } catch (Throwable $e) {

        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";

    }
}

?>

<h2>Login Pengguna</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<form method="post">

    <label>Email</label><br>
    <input type="email" name="email" required>

    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">Login</button>

</form>

<p>
    Belum punya akun?
    <a href="/lab10_php_oop/integrasi_oop/auth/register">
        Registrasi di sini
    </a>
</p>
