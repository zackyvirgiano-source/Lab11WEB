
<?php

// Fungsi untuk mengamankan output
function e($data)
{
    return htmlspecialchars((string)$data, ENT_QUOTES, "UTF-8");
}

// Memeriksa apakah form dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = $_POST["nama"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $tanggal = $_POST["tanggal_lahir"] ?? "";
    $jenisKelamin = $_POST["jenis_kelamin"] ?? "";
    $agama = $_POST["agama"] ?? "";
    $hobi = $_POST["hobi"] ?? [];
    $alamat = $_POST["alamat"] ?? "";

    echo "<h2>Data Mahasiswa Berhasil Diterima</h2>";

    echo "Nama: " . e($nama) . "<br>";
    echo "Email: " . e($email) . "<br>";
    echo "Tanggal Lahir: " . e($tanggal) . "<br>";
    echo "Jenis Kelamin: " . e($jenisKelamin) . "<br>";
    echo "Agama: " . e($agama) . "<br>";

    echo "Hobi: ";

    if (is_array($hobi)) {
        echo e(implode(", ", $hobi));
    }

    echo "<br>";
    echo "Alamat: " . nl2br(e($alamat)) . "<br>";

} else {

    echo "Tidak ada data yang dikirim.";

}

?>

<br>
<a href="form_input.php">Kembali ke Form</a>
