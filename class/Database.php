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
            "SELECT * FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Mendaftarkan pengguna baru
    public function registerUser($nama, $email, $passwordHash)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, 'user')"
        );

        $stmt->bind_param(
            "sss",
            $nama,
            $email,
            $passwordHash
        );

        return $stmt->execute();
    }

    // Mengambil pengguna berdasarkan ID
    public function findUserById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Mengambil semua pengguna (untuk admin)
    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email, role, created_at
             FROM users ORDER BY id ASC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengubah nama dan email pengguna
    public function updateProfile($id, $nama, $email)
    {
        $stmt = $this->conn->prepare(
            "UPDATE users SET nama = ?, email = ? WHERE id = ?"
        );

        $stmt->bind_param("ssi", $nama, $email, $id);

        return $stmt->execute();
    }

    // Mengubah password pengguna
    public function updatePassword($id, $passwordHash)
    {
        $stmt = $this->conn->prepare(
            "UPDATE users SET password_hash = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $passwordHash, $id);

        return $stmt->execute();
    }

    // Mengubah role pengguna (hanya dipakai admin)
    public function updateRole($id, $role)
    {
        $stmt = $this->conn->prepare(
            "UPDATE users SET role = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $role, $id);

        return $stmt->execute();
    }

    // Menghitung jumlah artikel (untuk dashboard)
    public function countArtikel()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM artikel");

        return (int)$result->fetch_assoc()["total"];
    }

    // Menghitung jumlah pengguna (untuk dashboard)
    public function countUsers()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM users");

        return (int)$result->fetch_assoc()["total"];
    }

    // Mengambil artikel terbaru (untuk dashboard)
    public function getLatestArtikel($limit = 5)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM artikel ORDER BY id DESC LIMIT ?"
        );

        $stmt->bind_param("i", $limit);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil data artikel untuk REST API
    public function getArtikelForApi()
    {
        $result = $this->conn->query(
            "SELECT id, judul, kategori, status, isi FROM artikel ORDER BY id DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan artikel melalui REST API
    public function createArtikelForApi($judul, $kategori, $status, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, status, isi) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $judul, $kategori, $status, $isi);
        $berhasil = $stmt->execute();
        $id = $berhasil ? $stmt->insert_id : 0;
        $stmt->close();

        return $berhasil ? $id : false;
    }

    // Memperbarui artikel melalui REST API
    public function updateArtikelForApi($id, $judul, $kategori, $status, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, kategori = ?, status = ?, isi = ? WHERE id = ?"
        );
        $stmt->bind_param("ssssi", $judul, $kategori, $status, $isi, $id);
        $berhasil = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        return $berhasil ? $affected : false;
    }

    // Menghapus artikel melalui REST API
    public function deleteArtikelForApi($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $berhasil = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        return $berhasil ? $affected : false;
    }

    // Mengambil artikel dengan pencarian dan pagination untuk Praktikum 13.
    // Pencarian mencakup judul, kategori, dan isi artikel.
    public function getArtikelPaginated($keyword, $page, $perPage)
    {
        $page = max(1, (int)$page);
        $perPage = max(1, min(50, (int)$perPage));
        $offset = ($page - 1) * $perPage;
        $like = '%' . $keyword . '%';

        $countStmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total
             FROM artikel
             WHERE judul LIKE ? OR kategori LIKE ? OR isi LIKE ?"
        );
        $countStmt->bind_param("sss", $like, $like, $like);
        $countStmt->execute();
        $total = (int)$countStmt->get_result()->fetch_assoc()['total'];
        $countStmt->close();

        $dataStmt = $this->conn->prepare(
            "SELECT id, judul, kategori, status, isi
             FROM artikel
             WHERE judul LIKE ? OR kategori LIKE ? OR isi LIKE ?
             ORDER BY id DESC
             LIMIT ? OFFSET ?"
        );
        $dataStmt->bind_param("sssii", $like, $like, $like, $perPage, $offset);
        $dataStmt->execute();
        $items = $dataStmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $dataStmt->close();

        return [
            'data' => $items,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int)ceil($total / $perPage)
        ];
    }

    // Menutup koneksi
    public function close()
    {
        $this->conn->close();
    }
}

?>
