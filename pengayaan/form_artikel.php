
<?php

$pesan = "";

$judul = "";
$kategori = "";
$status = "Draft";
$isi = "";
$tag = [];

function e($data)
{
    return htmlspecialchars((string)$data, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $status = $_POST["status"] ?? "";
    $isi = trim($_POST["isi"] ?? "");
    $tag = $_POST["tag"] ?? [];

    if (!is_array($tag)) {
        $tag = [];
    }

    if ($judul === "" || $kategori === "" || $isi === "") {

        $pesan = "Judul, kategori, dan isi wajib diisi.";

    } elseif (!in_array($status, ["Draft", "Publikasi"], true)) {

        $pesan = "Status tidak valid.";

    } else {

        $daftarTag = ["PHP", "HTML", "CSS", "JavaScript"];

        $tag = array_values(array_intersect($tag, $daftarTag));

        $pesan = "Data artikel berhasil divalidasi.";

    }
}

?>

<h2>Form Artikel</h2>

<p><?= e($pesan) ?></p>

<form method="POST">

    <label>Judul</label>
    <input type="text" name="judul" value="<?= e($judul) ?>" required>

    <br>

    <label>Kategori</label>
    <input type="text" name="kategori" value="<?= e($kategori) ?>" required>

    <br>

    <label>Status</label>

    <select name="status">

        <option value="Draft" <?= $status === "Draft" ? "selected" : "" ?>>
            Draft
        </option>

        <option value="Publikasi" <?= $status === "Publikasi" ? "selected" : "" ?>>
            Publikasi
        </option>

    </select>

    <br>

    <label>Tag</label>

    <?php
    $daftarTag = ["PHP", "HTML", "CSS", "JavaScript"];

    foreach ($daftarTag as $item):
    ?>

        <label>
            <input type="checkbox" name="tag[]"
                value="<?= e($item) ?>"
                <?= in_array($item, $tag, true) ? "checked" : "" ?>>

            <?= e($item) ?>
        </label>

    <?php endforeach; ?>

    <br><br>

    <label>Isi Artikel</label>

    <textarea name="isi" required><?= e($isi) ?></textarea>

    <br><br>

    <button type="submit">Kirim Artikel</button>

</form>
