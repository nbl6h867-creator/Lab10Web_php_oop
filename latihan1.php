<?php

class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

$mhs1 = new Mahasiswa("312310001", "Nabil", "Teknik Informatika");
$mhs2 = new Mahasiswa("312310002", "Alya Putri", "Sistem Informasi");
$mhs3 = new Mahasiswa("312310003", "Rizky Pratama", "Teknik Komputer");

echo "<h3>Data Awal Tiga Mahasiswa</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

// Ubah program studi hanya pada object pertama ($mhs1)
$mhs1->ubahProgramStudi("Rekayasa Perangkat Lunak");

echo "<h3>Setelah Program Studi Mahasiswa 1 Diubah</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();