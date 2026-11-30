
<?php

require_once __DIR__ . '/../../class/Database.php';
require_once __DIR__ . '/../../class/Form.php';

$db = new Database();

$pesan = "";

$judul = "";
$kategori = "";
$status = "Draft";
$isi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $status = $_POST["status"] ?? "Draft";
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $kategori === "" || $isi === "") {

        $pesan = "Semua field wajib diisi.";

    } elseif (!in_array($status, ["Draft", "Publikasi"], true)) {

        $pesan = "Status tidak valid.";

    } else {

        if ($db->insertArtikel($judul, $kategori, $status, $isi)) {

            header("Location: /lab10_php_oop/integrasi_oop/artikel/index");
            exit;

        } else {

            $pesan = "Data gagal disimpan.";

        }
    }
}

// Membuat object Form
$form = new Form("", "Simpan Artikel");

$form->addField("judul", "Judul Artikel", "text", [], true, $judul);

$form->addField("kategori", "Kategori", "text", [], true, $kategori);

$form->addField("status", "Status", "select", [
    "Draft" => "Draft",
    "Publikasi" => "Publikasi"
], true, $status);

$form->addField("isi", "Isi Artikel", "textarea", [], true, $isi);

?>

<h2>Tambah Artikel</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<?php $form->displayForm(); ?>

<?php $db->close(); ?>
