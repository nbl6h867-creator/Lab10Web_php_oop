<?php
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

function esc($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

$statusKoneksi = "";
$pesan = "";
$users = [];

try {
    $db = new Database();
    $statusKoneksi = "Koneksi database berhasil.";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus_id"])) {
            $idHapus = (int) $_POST["hapus_id"];
            $pesan = $db->deleteUser($idHapus)
                ? "Data user berhasil dihapus."
                : "Data user gagal dihapus.";
        } else {
            $nama = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");

            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan format email harus valid.";
            } else {
                try {
                    $pesan = $db->insertUser($nama, $email)
                        ? "Data berhasil disimpan."
                        : "Data gagal disimpan.";
                } catch (mysqli_sql_exception $e) {
                    $pesan = "Gagal menyimpan: email sudah terdaftar atau terjadi kesalahan query.";
                }
            }
        }
    }

    $users = $db->getAllUsers();
    $db->close();
} catch (RuntimeException $e) {
    $statusKoneksi = $e->getMessage();
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email", [], true);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Uji Database & Form OOP</title>
</head>

<body>
    <h2>Uji Koneksi & Integrasi Form + Database (OOP)</h2>
    <p><strong>Status:</strong> <?= esc($statusKoneksi) ?></p>

    <?php if ($pesan !== ""): ?>
        <p style="color: #145a86;"><strong>Info:</strong> <?= esc($pesan) ?></p>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <hr>
    <h3>Daftar Users (Database: latihan_oop)</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="4">Belum ada data pengguna.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= (int) $u["id"] ?></td>
                        <td><?= esc($u["nama"]) ?></td>
                        <td><?= esc($u["email"]) ?></td>
                        <td>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus user ini?');">
                                <input type="hidden" name="hapus_id" value="<?= (int) $u["id"] ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>