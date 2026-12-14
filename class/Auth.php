<?php

class Auth
{
    // Alamat dasar aplikasi
    const BASE = "/lab12_oop";

    // Memeriksa apakah pengguna sudah login
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    // Mengambil data pengguna yang sedang login
    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    // Memeriksa apakah pengguna adalah admin
    public static function isAdmin()
    {
        return self::check() && self::user()["role"] === "admin";
    }

    // Menyimpan data pengguna ke session saat login berhasil
    public static function login($user)
    {
        // Membuat ID session baru agar aman dari session fixation
        session_regenerate_id(true);

        $_SESSION["user"] = [
            "id" => (int)$user["id"],
            "nama" => $user["nama"],
            "email" => $user["email"],
            "role" => $user["role"]
        ];
    }

    // Menghapus session saat logout
    public static function logout()
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $p = session_get_cookie_params();
            setcookie(
                session_name(),
                "",
                time() - 42000,
                $p["path"],
                $p["domain"],
                $p["secure"],
                $p["httponly"]
            );
        }

        session_destroy();
    }

    // Redirect ke route tertentu, contoh: Auth::redirect("auth/login")
    public static function redirect($route)
    {
        header("Location: " . self::BASE . "/" . $route);
        exit;
    }

    // Menyimpan pesan sekali tampil (flash message)
    public static function setFlash($pesan)
    {
        $_SESSION["flash"] = $pesan;
    }

    // Mengambil lalu menghapus flash message
    public static function getFlash()
    {
        $pesan = $_SESSION["flash"] ?? "";
        unset($_SESSION["flash"]);

        return $pesan;
    }

    // Memastikan pengguna sudah login
    public static function requireLogin()
    {
        if (!self::check()) {
            self::redirect("auth/login");
        }
    }

    // Untuk halaman login/register: kalau sudah login, ke dashboard
    public static function guest()
    {
        if (self::check()) {
            self::redirect("dashboard/index");
        }
    }

    // Memastikan pengguna memiliki role tertentu
    public static function requireRole($role)
    {
        self::requireLogin();

        if (self::user()["role"] !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}

?>
