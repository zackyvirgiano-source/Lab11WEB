
<?php

require_once __DIR__ . '/../../class/Database.php';
require_once __DIR__ . '/../../class/Form.php';

$db = new Database();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    echo "ID artikel tidak valid.";
    return;
}

$data = $db->getArtikel($id);

if (!$data) {
    echo "Artikel tidak ditemukan.";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $status = $_POST["status"] ?? "";
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $kategori === "" || $isi === "") {

        $pesan = "Semua field wajib diisi.";

    } elseif (!in_array($status, ["Draft", "Publikasi"], true)) {

        $pesan = "Status tidak valid.";

    } else {

        if ($db->updateArtikel($id, $judul, $kategori, $status, $isi)) {

            header("Location: /lab10_php_oop/integrasi_oop/artikel/index");
            exit;

        } else {

            $pesan = "Data gagal diubah.";

        }
    }

    $data["judul"] = $judul;
    $data["kategori"] = $kategori;
    $data["status"] = $status;
    $data["isi"] = $isi;
}

// Membuat object Form
$form = new Form("", "Simpan Perubahan");

$form->addField("judul", "Judul Artikel", "text", [], true, $data["judul"]);

$form->addField("kategori", "Kategori", "text", [], true, $data["kategori"]);

$form->addField("status", "Status", "select", [
    "Draft" => "Draft",
    "Publikasi" => "Publikasi"
], true, $data["status"]);

$form->addField("isi", "Isi Artikel", "textarea", [], true, $data["isi"]);

?>

<h2>Ubah Artikel</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<?php $form->displayForm(); ?>

<?php $db->close(); ?>
