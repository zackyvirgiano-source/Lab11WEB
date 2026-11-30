
<?php

require_once __DIR__ . '/class/Database.php';

try {

    // Membuat object Database
    $db = new Database();

    echo "<h2>Koneksi Database Berhasil</h2>";

    // Menambahkan data
    $hasil = $db->insertUser("Fachmi", "fachmi@gmail.com");

    if ($hasil) {
        echo "Data berhasil ditambahkan.<br>";
    } else {
        echo "Data gagal ditambahkan.<br>";
    }

    // Membaca data
    echo "<h3>Daftar User</h3>";

    $users = $db->getAllUsers();

    foreach ($users as $user) {
        echo "ID: " . htmlspecialchars($user["id"]) . "<br>";
        echo "Nama: " . htmlspecialchars($user["nama"]) . "<br>";
        echo "Email: " . htmlspecialchars($user["email"]) . "<br>";
        echo "<hr>";
    }

    // Menutup koneksi
    $db->close();

} catch (Throwable $e) {

    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());

}

?>
