
<?php

class Database
{
    protected $conn;

    // Constructor untuk koneksi database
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

    // Membaca seluruh data user
    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan user
    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);

        return $stmt->execute();
    }

    // Menghapus user
    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // Menutup koneksi
    public function close()
    {
        $this->conn->close();
    }
}

?>
