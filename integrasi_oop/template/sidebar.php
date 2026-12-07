
<nav>

    <h3>Menu</h3>

    <?php if (Auth::check()): ?>

        <a href="/lab10_php_oop/integrasi_oop/dashboard/index">
            Dashboard
        </a>

        <a href="/lab10_php_oop/integrasi_oop/artikel/index">
            Daftar Artikel
        </a>

        <a href="/lab10_php_oop/integrasi_oop/artikel/tambah">
            Tambah Artikel
        </a>

        <a href="/lab10_php_oop/integrasi_oop/kategori/index">
            Daftar Kategori
        </a>

        <a href="/lab10_php_oop/integrasi_oop/kategori/tambah">
            Tambah Kategori
        </a>

        <a href="/lab10_php_oop/integrasi_oop/auth/logout">
            Logout
        </a>

    <?php else: ?>

        <a href="/lab10_php_oop/integrasi_oop/artikel/index">
            Daftar Artikel
        </a>

        <a href="/lab10_php_oop/integrasi_oop/kategori/index">
            Daftar Kategori
        </a>

        <a href="/lab10_php_oop/integrasi_oop/auth/login">
            Login
        </a>

        <a href="/lab10_php_oop/integrasi_oop/auth/register">
            Registrasi
        </a>

    <?php endif; ?>

</nav>

