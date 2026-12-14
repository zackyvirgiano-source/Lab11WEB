<?php

// Kalau sudah login, langsung ke dashboard
Auth::guest();

$errors = [];
$email = "";
$flash = Auth::getFlash();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $errors[] = "Email dan password wajib diisi.";

    } else {

        $db = new Database();
        $user = $db->findUserByEmail($email);
        $db->close();

        // Pesan error dibuat sama agar tidak membocorkan email yang terdaftar
        if (!$user || !password_verify($password, $user["password_hash"])) {

            $errors[] = "Email atau password salah.";

        } else {

            Auth::login($user);
            Auth::redirect("dashboard/index");
        }
    }
}

include __DIR__ . "/../../template/auth_header.php";

?>

<h2>Login</h2>

<?php if ($flash !== ""): ?>
    <div class="success"><?= htmlspecialchars($flash) ?></div>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<form method="post" action="<?= Auth::BASE ?>/auth/login">

    <label>Email</label>
    <input type="text" name="email" value="<?= htmlspecialchars($email) ?>">

    <label>Password</label>
    <input type="password" name="password">

    <button type="submit">Masuk</button>

</form>

<div class="auth-link">
    Belum punya akun?
    <a href="<?= Auth::BASE ?>/auth/register">Daftar</a>
</div>

<?php include __DIR__ . "/../../template/auth_footer.php"; ?>
