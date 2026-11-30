
<?php

require_once __DIR__ . '/class/Database.php';

try {

    $db = new Database();

    $id = 1;

    if ($db->deleteUser($id)) {
        echo "Data user berhasil dihapus.";
    } else {
        echo "Data user gagal dihapus.";
    }

    $db->close();

} catch (Throwable $e) {

    echo "Error: " . htmlspecialchars($e->getMessage());

}

?>
