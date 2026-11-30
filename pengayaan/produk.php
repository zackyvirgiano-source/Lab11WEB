
<?php

class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    // Constructor
    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    // Mengubah harga
    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru > 0) {
            $this->harga = $hargaBaru;
        }
    }

    // Menambah stok
    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
        }
    }

    // Menampilkan informasi produk
    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . "<br>";
        echo "<hr>";
    }
}

// Membuat object
$produk1 = new Produk("P001", "Laptop", 8000000, 10);

// Menampilkan data awal
echo "<h2>Data Produk</h2>";
$produk1->tampilkanInfo();

// Mengubah harga dan stok
$produk1->ubahHarga(7500000);
$produk1->tambahStok(5);

// Menampilkan data setelah perubahan
echo "<h2>Setelah Perubahan</h2>";
$produk1->tampilkanInfo();

?>
