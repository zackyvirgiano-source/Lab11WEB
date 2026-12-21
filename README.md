# Praktikum 11 — Autentikasi dan Hak Akses (PHP OOP)

|                 |                         |
| --------------- | ----------------------- |
| **Nama**        | Muhammad Zacky Virgiano |
| **Kelas**       | I251B                   |
| **NIM**         | 312510349               |
| **Mata Kuliah** | Pemrograman Web         |

---

## 1. Deskripsi

Project ini adalah pengembangan aplikasi CRUD Artikel dari Praktikum 10 (`integrasi_oop`).
Ditambahkan sistem **registrasi, login, logout, session, dashboard, profil, dan hak akses berdasarkan role**
(`user` dan `admin`). Aplikasi tetap memakai struktur modular dengan satu pintu masuk (`index.php`).

## 2. Cara Menjalankan

1. Salin folder `lab12_oop` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** di XAMPP.
3. Buka phpMyAdmin, lalu import file `database/lab12_artikel.sql`
   (otomatis membuat database `lab12_artikel`, tabel `artikel`, tabel `users`, dan 1 akun admin).
4. Buka `http://localhost/lab12_oop/`.

**Akun admin bawaan:** `admin@example.com` / `admin123` (disarankan diganti lewat menu Profil).

> Catatan: `mod_rewrite` harus aktif dan `AllowOverride All` diizinkan agar `.htaccess` bekerja.

## 3. Struktur Folder

```
lab12_oop/
├── .htaccess                  URL rewrite ke index.php
├── config.php                 Konfigurasi database (lab12_artikel)
├── index.php                  Front controller: routing + proteksi login
├── README.md
├── database/
│   └── lab12_artikel.sql      Skrip pembuatan database dan tabel
├── class/
│   ├── Database.php           Akses database (artikel + users)
│   ├── Form.php               Pembuat form (dari Praktikum 10)
│   └── Auth.php               Autentikasi, session, role
├── module/
│   ├── auth/                  login.php, register.php, logout.php
│   ├── dashboard/index.php    Halaman utama setelah login
│   ├── profil/index.php       Ubah nama, email, password
│   ├── user/index.php         Kelola role pengguna (admin)
│   ├── artikel/               CRUD artikel
│   └── kategori/              Halaman kategori
└── template/
    ├── header.php, sidebar.php, footer.php        Layout utama
    └── auth_header.php, auth_footer.php           Layout login/register
```

## 4. Database

Tabel `users`:

| Kolom         | Tipe                    | Keterangan              |
| ------------- | ----------------------- | ----------------------- |
| id            | INT, PK, AUTO_INCREMENT |                         |
| nama          | VARCHAR(100)            |                         |
| email         | VARCHAR(150), UNIQUE    | Dipakai untuk login     |
| password_hash | VARCHAR(255)            | Hasil `password_hash()` |
| role          | ENUM('user','admin')    | Default `user`          |
| created_at    | TIMESTAMP               | Waktu registrasi        |

## 5. Penjelasan Kode

### 5.1 `index.php` — Front controller dan routing

- `ob_start()` dan `session_start()` dipanggil paling awal (tanpa spasi/baris kosong sebelum `<?php`)
  agar session dan `header()` tidak error.
- URL dibaca dari `PATH_INFO`, contoh `/artikel/index` → modul `artikel`, halaman `index`.
  Jika kosong, halaman default adalah `dashboard/index`.
- `$routes` adalah **whitelist** halaman yang diizinkan. Route di luar daftar menghasilkan 404,
  sehingga pengguna tidak bisa membuka file sembarangan.
- Halaman `auth/login`, `auth/register`, `auth/logout` ditampilkan **tanpa** header dan sidebar.
- Semua halaman lain memanggil `Auth::requireLogin()`. Belum login → diarahkan ke halaman login.
- Modul `user` dan route `artikel/hapus` memanggil `Auth::requireRole("admin")` **sebelum** ada output,
  sehingga pengguna biasa langsung mendapat respons 403.

### 5.2 `class/Auth.php` — Autentikasi

| Method                      | Fungsi                                                                                                                                                 |
| --------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `check()`                   | Mengembalikan `true` jika session `user` ada                                                                                                           |
| `user()`                    | Mengambil data pengguna dari session (id, nama, email, role)                                                                                           |
| `isAdmin()`                 | `true` jika role pengguna adalah `admin`                                                                                                               |
| `login($user)`              | Memanggil `session_regenerate_id(true)` (mencegah _session fixation_) lalu menyimpan data user ke session. Hash password **tidak** disimpan di session |
| `logout()`                  | Mengosongkan `$_SESSION`, menghapus cookie session, lalu `session_destroy()`                                                                           |
| `redirect($route)`          | Mengarahkan ke route di dalam aplikasi, lalu `exit`                                                                                                    |
| `setFlash()` / `getFlash()` | Pesan sekali tampil (misal "Registrasi berhasil")                                                                                                      |
| `requireLogin()`            | Paksa login, jika belum diarahkan ke `auth/login`                                                                                                      |
| `guest()`                   | Untuk login/register: jika sudah login diarahkan ke dashboard                                                                                          |
| `requireRole($role)`        | Memastikan role sesuai, jika tidak muncul 403                                                                                                          |

### 5.3 `class/Database.php` — Method yang ditambahkan

Semua query memakai **prepared statement** (`prepare`, `bind_param`) untuk mencegah SQL Injection.

- `findUserByEmail($email)` dan `registerUser($nama, $email, $hash)` — dipakai login dan register.
- `findUserById($id)` — mengambil data profil.
- `updateProfile($id, $nama, $email)` dan `updatePassword($id, $hash)` — halaman profil.
- `getAllUsers()` dan `updateRole($id, $role)` — kelola pengguna (admin).
- `countArtikel()`, `countUsers()`, `getLatestArtikel($limit)` — statistik dashboard.

### 5.4 `module/auth/register.php`

1. `Auth::guest()` — pengguna yang sudah login tidak perlu mendaftar.
2. Validasi server: nama wajib, email valid (`filter_var`), password minimal 6 karakter, konfirmasi harus sama.
3. Cek email ganda dengan `findUserByEmail()`.
4. Password di-hash dengan `password_hash($password, PASSWORD_DEFAULT)` lalu disimpan; role otomatis `user`.
5. Berhasil → flash message dan redirect ke login. Semua output dilewatkan `htmlspecialchars()` (anti XSS).

### 5.5 `module/auth/login.php`

1. Mencari user berdasarkan email, lalu memverifikasi dengan `password_verify()`.
2. Pesan gagal dibuat sama ("Email atau password salah") agar tidak membocorkan email yang terdaftar.
3. Berhasil → `Auth::login()` lalu redirect ke dashboard.

### 5.6 `module/auth/logout.php`

Memanggil `Auth::logout()`, membuat session baru hanya untuk pesan "Anda telah logout", lalu redirect ke login.

### 5.7 `module/dashboard/index.php`

Menampilkan nama dan role pengguna, total artikel, 5 artikel terbaru, dan total pengguna (**hanya untuk admin**).

### 5.8 `module/profil/index.php`

Dua form dalam satu halaman, dibedakan oleh input tersembunyi `aksi`:

- `aksi=profil` — ubah nama dan email (email tidak boleh dipakai pengguna lain; session ikut diperbarui).
- `aksi=password` — wajib mengisi password lama (`password_verify`), password baru minimal 6 karakter.

### 5.9 `module/user/index.php` (khusus admin)

Tabel semua pengguna dan form untuk mengubah role `user` ↔ `admin`.
Admin tidak dapat mengubah role akunnya sendiri agar tidak terkunci dari hak admin.

### 5.10 Perubahan di modul artikel

- `hapus.php` — dibatasi dengan `Auth::requireRole("admin")`.
- `index.php` — tombol **Hapus** hanya muncul untuk admin; **Ubah** untuk semua pengguna yang login.
- Semua redirect dan link diganti dari `/lab10_php_oop/integrasi_oop/` ke `/lab12_oop/`.

### 5.11 Template

- `header.php` — menampilkan nama, role, dan link logout; menambah CSS untuk kartu, panel, dan pesan.
- `sidebar.php` — menu Dashboard, Artikel, Kategori, Profil, Logout. Menu **Kelola Pengguna** hanya tampil untuk admin.
- `auth_header.php` / `auth_footer.php` — layout sederhana tanpa sidebar untuk login dan register.

## 6. Hak Akses

| Halaman / Aksi                                           | Tamu |       User       |      Admin       |
| -------------------------------------------------------- | :--: | :--------------: | :--------------: |
| Login, Register                                          |  ✔   | ✘ (ke dashboard) | ✘ (ke dashboard) |
| Dashboard, Artikel (lihat/tambah/ubah), Kategori, Profil |  ✘   |        ✔         |        ✔         |
| Hapus artikel                                            |  ✘   |     ✘ (403)      |        ✔         |
| Kelola pengguna                                          |  ✘   |     ✘ (403)      |        ✔         |

## 7. Skenario Pengujian

| No  | Skenario                                                    | Hasil yang diharapkan                                                |
| --- | ----------------------------------------------------------- | -------------------------------------------------------------------- |
| 1   | Buka `/lab12_oop/` tanpa login                              | Redirect ke `/auth/login`                                            |
| 2   | Buka `/artikel/index` tanpa login                           | Redirect ke `/auth/login`                                            |
| 3   | Register dengan form kosong                                 | Muncul pesan error validasi                                          |
| 4   | Register data valid                                         | Redirect ke login, data masuk tabel `users` dengan password ter-hash |
| 5   | Register email yang sama                                    | "Email sudah terdaftar."                                             |
| 6   | Login dengan password salah                                 | "Email atau password salah."                                         |
| 7   | Login benar                                                 | Masuk ke dashboard, nama tampil di header                            |
| 8   | Buka `/auth/login` saat sudah login                         | Redirect ke dashboard                                                |
| 9   | User biasa membuka `/user/index` atau `/artikel/hapus?id=1` | 403                                                                  |
| 10  | Ubah profil dan ganti password                              | Berhasil; password lama salah ditolak                                |
| 11  | Logout lalu buka dashboard                                  | Kembali ke login                                                     |
| 12  | Login admin, ubah role pengguna                             | Role berubah; tombol Hapus muncul untuk admin                        |

## 8. Screenshot

> Tempel screenshot hasil pengujian di bagian ini.

1. Halaman registrasi
2. Halaman login
3. Dashboard
4. Daftar artikel (user vs admin)
5. Halaman profil
6. Kelola pengguna (admin)
7. Tabel `users` di phpMyAdmin

## 9. Kesimpulan

Isi sendiri.

## 10. Praktikum 12 — Integrasi REST API dan Fetch/AJAX

Praktikum 12 melanjutkan project ini. Tidak perlu membuat aplikasi baru. Fitur yang ditambahkan:

- `api/artikel.php` menyediakan endpoint JSON dengan method GET, POST, PUT, PATCH, dan DELETE.
- `assets/js/artikel-api.js` mengambil data menggunakan Fetch dan mengirim data JSON tanpa reload.
- `module/artikel/api-demo.php` adalah halaman demo integrasi API.
- GET menampilkan artikel dari tabel `artikel`; POST membutuhkan pengguna login.
- Request perubahan data memakai token CSRF. DELETE hanya dapat dilakukan admin, mengikuti hak akses hapus artikel pada project ini.
- Semua query API menggunakan prepared statement melalui method publik pada `Database.php`.

### URL Praktikum 12

| Fungsi         | URL / Method                                                                |
| -------------- | --------------------------------------------------------------------------- |
| Halaman demo   | `http://localhost/lab12_oop/artikel/api-demo`                               |
| Daftar artikel | `http://localhost/lab12_oop/api/artikel.php` (GET)                          |
| Tambah artikel | `http://localhost/lab12_oop/api/artikel.php` (POST, login + CSRF)           |
| Ubah artikel   | `http://localhost/lab12_oop/api/artikel.php?id=1` (PUT/PATCH, login + CSRF) |
| Hapus artikel  | `http://localhost/lab12_oop/api/artikel.php?id=1` (DELETE, admin + CSRF)    |

### Cara pengujian

1. Import `database/lab12_artikel.sql` jika database belum tersedia.
2. Jalankan Apache dan MySQL di XAMPP.
3. Login ke `http://localhost/lab12_oop/`. Akun awal: `admin@example.com` / `admin123`.
4. Buka menu **Demo REST API** atau URL `http://localhost/lab12_oop/artikel/api-demo`.
5. Periksa respons GET dengan membuka `http://localhost/lab12_oop/api/artikel.php`.
6. Tambahkan artikel dari form demo. Data akan tersimpan tanpa reload halaman.
7. Buka DevTools (F12) → Network untuk melihat request, method, status, payload, dan response.

Catatan: alamat dasar aplikasi saat ini `/lab12_oop`. Jika nama folder diubah, sesuaikan `Auth::BASE`, URL pada file JavaScript, tautan template, dan `RewriteBase` pada `.htaccess`.


## 8. Pembaruan Praktikum 13 — Pagination, AJAX Search, Testing, dan Evaluasi

Project ini melanjutkan aplikasi Praktikum 12. Fitur lama (login, role, CRUD artikel, dan REST API) dipertahankan.

### 8.1 Fitur yang ditambahkan
- Pencarian artikel secara asynchronous menggunakan Fetch API tanpa reload seluruh halaman. Pencarian mencakup judul, kategori, dan isi.
- Pagination sisi server menggunakan `LIMIT` dan `OFFSET`, dengan pilihan 5, 10, atau 20 data per halaman.
- Debounce 350 ms agar request tidak dikirim pada setiap ketikan.
- Endpoint `api/artikel-list.php` mengembalikan JSON, memeriksa sesi login, memvalidasi parameter, dan memakai prepared statement.
- Tampilan data memakai `textContent` agar isi respons tidak dieksekusi sebagai HTML. Request lama dibatalkan saat pencarian baru dilakukan.

### 8.2 File yang ditambahkan/diubah
- `api/artikel-list.php` — endpoint GET untuk pencarian dan pagination.
- `assets/js/artikel-list.js` — Fetch API, debounce, render tabel, dan navigasi halaman.
- `module/artikel/index.php` — kolom pencarian dan kontrol pagination.
- `class/Database.php` — method `getArtikelPaginated()` dengan query terparameterisasi.

### 8.3 Cara menguji fitur baru
1. Login ke aplikasi, lalu buka menu Artikel.
2. Pastikan maksimal 10 data tampil pada awalnya; ubah pilihan menjadi 5 atau 20 untuk menguji jumlah data per halaman.
3. Klik Berikutnya dan Sebelumnya. Data harus berubah tanpa reload penuh.
4. Cari kata yang ada pada judul, kategori, atau isi. Hasil harus sesuai.
5. Cari kata yang tidak ada. Pesan `Data tidak ditemukan.` harus tampil.
6. Hapus kata pencarian. Seluruh data kembali ditampilkan dari halaman pertama.
7. Coba akses `api/artikel-list.php` tanpa login. Endpoint harus mengembalikan HTTP 401 dan JSON.
8. Periksa Developer Tools → Network. Request harus menuju `api/artikel-list.php` dengan parameter `q`, `page`, dan `per_page`.

### 8.4 Test case fitur Pagination/AJAX
| ID | Skenario | Hasil yang diharapkan | Hasil aktual/status |
|---|---|---|---|
| AJ-01 | Buka daftar artikel | Data halaman pertama tampil, maksimal sesuai pilihan per halaman | Isi saat pengujian |
| AJ-02 | Klik Berikutnya | Halaman berikutnya tampil tanpa reload penuh | Isi saat pengujian |
| AJ-03 | Klik Sebelumnya | Kembali ke halaman sebelumnya | Isi saat pengujian |
| AJ-04 | Cari kata yang cocok | Hanya artikel yang cocok tampil | Isi saat pengujian |
| AJ-05 | Cari kata yang tidak cocok | Pesan data tidak ditemukan tampil | Isi saat pengujian |
| AJ-06 | Ubah kata kunci saat berada di halaman akhir | Hasil pencarian dimulai dari halaman 1 | Isi saat pengujian |
| AJ-07 | Kosongkan pencarian | Seluruh artikel tampil kembali dari halaman 1 | Isi saat pengujian |
| AJ-08 | Akses endpoint tanpa login | HTTP 401 dengan respons JSON | Isi saat pengujian |

### 8.5 Checklist tugas Praktikum 13 lainnya
Bagian berikut harus dilengkapi berdasarkan pengujian nyata pada komputer dan aplikasi yang dijalankan. Jangan mengisi PASS atau angka performa sebelum pengukuran dilakukan.

- [ ] Minimal 10 test case fungsional untuk login, logout, akses halaman, CRUD, validasi, dan API.
- [ ] Catat hasil aktual, PASS/FAIL, waktu, serta screenshot setiap test case.
- [ ] Dokumentasikan minimal dua temuan debugging/risiko, penyebab, perbaikan, dan hasil pengujian ulang.
- [ ] Audit minimal dua halaman melalui DevTools Network/Lighthouse; catat jumlah request, transfer size, resource terbesar, request terlama, dan skor.
- [ ] Terapkan minimal satu optimasi yang aman dan bandingkan hasil sebelum-sesudah.
- [ ] Uji usability kepada minimal tiga responden dengan lima skenario: login, menemukan daftar, tambah data, ubah data, dan logout. Catat keberhasilan, waktu, serta komentar.
- [ ] Buat analisis prioritas temuan dan kesimpulan berdasarkan bukti.

Catatan: pengujian browser, pengukuran Lighthouse, dan observasi responden tidak dapat dianggap sudah dilakukan hanya karena kode telah ditambahkan. Lakukan langkah-langkah di atas di lingkungan XAMPP dan lampirkan bukti asli.
