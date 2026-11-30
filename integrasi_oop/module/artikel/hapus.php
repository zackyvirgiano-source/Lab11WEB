
<?php

require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {

    echo "ID artikel tidak valid.";

} else {

    if ($db->deleteArtikel($id)) {

        header("Location: /lab10_php_oop/integrasi_oop/artikel/index");
        exit;

    } else {

        echo "Data artikel gagal dihapus.";

    }
}

$db->close();

?>
