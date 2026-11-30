
<?php

// Membuat class Mahasiswa
class Mahasiswa
{
    // Property
    private $nim;
    private $nama;
    private $programStudi;

    // Constructor
    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    // Method untuk menampilkan data
    public function tampilkanData()
    {
        echo "NIM: " . $this->nim . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Program Studi: " . $this->programStudi . "<br>";
        echo "<hr>";
    }

    // Method untuk mengubah program studi
    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Membuat tiga object mahasiswa
$mahasiswa1 = new Mahasiswa("202601001", "Andi", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("202601002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("202601003", "Citra", "Manajemen");

// Menampilkan data awal
echo "<h2>Data Mahasiswa</h2>";

$mahasiswa1->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();

// Mengubah program studi mahasiswa pertama
$mahasiswa1->ubahProgramStudi("Sistem Informasi");

// Menampilkan data setelah perubahan
echo "<h2>Setelah Perubahan</h2>";

$mahasiswa1->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();

?>
