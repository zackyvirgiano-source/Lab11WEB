
<?php

require_once __DIR__ . '/class/Form.php';

// Membuat object Form
$form = new Form("proses.php", "Simpan Data");

// Menambahkan field
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "text", [], true);
$form->addField("password", "Password", "password", [], true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true);

$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], true);

$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
], true, "Islam");

$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Gaming" => "Gaming"
]);

$form->addField("alamat", "Alamat", "textarea", [], true, "Masukkan alamat lengkap");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa</title>
</head>
<body>

    <h2>Form Input Mahasiswa</h2>

    <?php $form->displayForm(); ?>

</body>
</html>
