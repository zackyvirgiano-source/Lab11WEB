
<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    // Menampilkan semua artikel
    public function getAllArtikel()
    {
        $result = $this->conn->query(
            "SELECT * FROM artikel ORDER BY id DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil satu artikel
    public function getArtikel($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Menambahkan artikel
    public function insertArtikel($judul, $kategori, $status, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, status, isi)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $judul, $kategori, $status, $isi);

        return $stmt->execute();
    }

    // Mengubah artikel
    public function updateArtikel($id, $judul, $kategori, $status, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel
             SET judul = ?, kategori = ?, status = ?, isi = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ssssi",
            $judul,
            $kategori,
            $status,
            $isi,
            $id
        );

        return $stmt->execute();
    }

    // Menghapus artikel
    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // Mencari pengguna berdasarkan email
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    // Mendaftarkan pengguna baru
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $nama,
            $email,
            $passwordHash,
            $role
        );

        return $stmt->execute();
    }

    // Menutup koneksi
    public function close()
    {
        $this->conn->close();
    }
}

?>
