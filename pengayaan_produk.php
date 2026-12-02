<?php

class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = (int) $harga;
        $this->stok = (int) $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ((int) $hargaBaru >= 0) {
            $this->harga = (int) $hargaBaru;
        }
    }

    public function tambahStok($jumlah)
    {
        if ((int) $jumlah > 0) {
            $this->stok += (int) $jumlah;
        }
    }

    public function tampilkanInfo()
    {
        echo "Kode Produk: " . htmlspecialchars($this->kode, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama Produk: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . " unit<br><br>";
    }
}

$produk1 = new Produk("PRD-001", "Laptop Gaming Victus", 12500000, 5);
echo "<h3>Data Awal Produk</h3>";
$produk1->tampilkanInfo();

$produk1->ubahHarga(11900000);
$produk1->tambahStok(3);

echo "<h3>Setelah Ubah Harga dan Tambah Stok</h3>";
$produk1->tampilkanInfo();