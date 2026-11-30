
<?php

ob_start();

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';

// Membaca URL
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

// Menentukan module dan page
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

// Daftar route yang diizinkan
$routes = [

    "artikel/index" => __DIR__ . "/module/artikel/index.php",

    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",

    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",

    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",

    "kategori/index" => __DIR__ . "/module/kategori/index.php",

    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",

    "kategori/ubah" => __DIR__ . "/module/kategori/ubah.php"

];

$routeKey = $module . "/" . $page;

// Menampilkan header
include __DIR__ . "/template/header.php";

// Memeriksa route
if (isset($routes[$routeKey])) {

    require $routes[$routeKey];

} else {

    http_response_code(404);

    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";

}

// Menampilkan footer
include __DIR__ . "/template/footer.php";

ob_end_flush();

?>
