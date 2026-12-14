<?php

ob_start();
session_start();

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

// Membaca URL
$path = $_SERVER["PATH_INFO"] ?? "/dashboard/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

// Menentukan module dan page
$module = $segments[0] ?? "dashboard";
$page = $segments[1] ?? "index";

// Daftar route yang diizinkan
$routes = [

    // Autentikasi
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    // Dashboard dan profil
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index" => __DIR__ . "/module/profil/index.php",

    // Kelola pengguna (khusus admin)
    "user/index" => __DIR__ . "/module/user/index.php",

    // Artikel
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",

    // Kategori
    "kategori/index" => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah" => __DIR__ . "/module/kategori/ubah.php"

];

$routeKey = $module . "/" . $page;

// Halaman tanpa template utama (tanpa header dan sidebar)
$authPages = ["auth/login", "auth/register", "auth/logout"];

// Route tidak ditemukan
if (!isset($routes[$routeKey])) {

    Auth::requireLogin();

    include __DIR__ . "/template/header.php";
    http_response_code(404);
    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
    include __DIR__ . "/template/footer.php";

    ob_end_flush();
    exit;
}

// Halaman auth: tanpa header dan sidebar
if (in_array($routeKey, $authPages, true)) {

    require $routes[$routeKey];

    ob_end_flush();
    exit;
}

// Semua halaman lain wajib login
Auth::requireLogin();

// Halaman khusus admin diperiksa sebelum ada output apa pun
if ($module === "user" || $routeKey === "artikel/hapus") {
    Auth::requireRole("admin");
}

// Menampilkan header (sudah memuat sidebar)
include __DIR__ . "/template/header.php";

require $routes[$routeKey];

// Menampilkan footer
include __DIR__ . "/template/footer.php";

ob_end_flush();

?>
