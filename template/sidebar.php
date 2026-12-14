<nav>

    <h3>Menu</h3>

    <a href="/lab12_oop/dashboard/index">
        Dashboard
    </a>

    <a href="/lab12_oop/artikel/index">
        Daftar Artikel
    </a>

    <a href="/lab12_oop/artikel/api-demo">
        Demo REST API
    </a>

    <a href="/lab12_oop/artikel/tambah">
        Tambah Artikel
    </a>

    <a href="/lab12_oop/kategori/index">
        Daftar Kategori
    </a>

    <a href="/lab12_oop/kategori/tambah">
        Tambah Kategori
    </a>

    <hr>

    <a href="/lab12_oop/profil/index">
        Profil Saya
    </a>

    <?php if (Auth::isAdmin()): ?>
    <a href="/lab12_oop/user/index">
        Kelola Pengguna
    </a>
    <?php endif; ?>

    <a href="/lab12_oop/auth/logout">
        Logout
    </a>

</nav>
