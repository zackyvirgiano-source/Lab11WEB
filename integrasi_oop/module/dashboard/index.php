
<?php

$user = Auth::user();

?>

<h2>Dashboard Pengguna</h2>

<p>
    Selamat datang,
    <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>!
</p>

<p>
    Email:
    <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?>
</p>

<p>
    Role:
    <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
</p>

<a href="/lab10_php_oop/integrasi_oop/auth/logout">
    Logout
</a>
