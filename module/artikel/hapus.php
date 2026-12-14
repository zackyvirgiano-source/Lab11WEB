<?php

require_once __DIR__ . '/../../class/Database.php';

// Hanya admin yang boleh menghapus artikel
Auth::requireRole("admin");

$db = new Database();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {

    echo "ID artikel tidak valid.";

} else {

    if ($db->deleteArtikel($id)) {

        header("Location: /lab12_oop/artikel/index");
        exit;

    } else {

        echo "Data artikel gagal dihapus.";

    }
}

$db->close();

?>
