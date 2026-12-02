<?php

class Database
{
    protected $conn;

    public function __construct($dbName = null)
    {
        require __DIR__ . '/../config.php';
        $targetDb = $dbName ?? $config["db_name"];

        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $targetDb
            );
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function getConnection()
    {
        return $this->conn;
    }

    public function prepare($sql)
    {
        return $this->conn->prepare($sql);
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // === METHOD PENGAYAAN: ARTIKEL ===
    public function getAllArtikel()
    {
        $result = $this->conn->query("SELECT * FROM artikel ORDER BY id_artikel DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id_artikel = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data;
    }

    public function insertArtikel($judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updateArtikel($id, $judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, kategori = ?, status = ?, tag = ?, isi = ? WHERE id_artikel = ?");
        $stmt->bind_param("sssssi", $judul, $kategori, $status, $tag, $isi, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id_artikel = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // === METHOD PENGAYAAN: KATEGORI ===
    public function getAllKategori()
    {
        $result = $this->conn->query("SELECT * FROM kategori ORDER BY id_kategori DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getKategoriById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data;
    }

    public function insertKategori($namaKategori, $keterangan)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
        $stmt->bind_param("ss", $namaKategori, $keterangan);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updateKategori($id, $namaKategori, $keterangan)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama_kategori = ?, keterangan = ? WHERE id_kategori = ?");
        $stmt->bind_param("ssi", $namaKategori, $keterangan, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function close()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}