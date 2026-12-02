<?php
require_once __DIR__ . '/class/Form.php';

function esc($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email", [], true);
$form->addField("pass", "Password", "password", [], true);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], true);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
], true, "Islam"); // Nilai default: Islam
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, "Jl. Merdeka No. 1"); // Nilai default textarea
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Input Mahasiswa (OOP)</title>
</head>

<body>
    <h2>Form Input Mahasiswa</h2>
    <?php $form->displayForm(); ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <hr>
        <h3>Hasil Data yang Dikirim (POST):</h3>
        <ul>
            <li><strong>Nama Lengkap:</strong> <?= esc($_POST["nama"] ?? "") ?></li>
            <li><strong>Email:</strong> <?= esc($_POST["email"] ?? "") ?></li>
            <li><strong>Password:</strong> <?= str_repeat("*", strlen($_POST["pass"] ?? "")) ?> (tersimpan aman)</li>
            <li><strong>Tanggal Lahir:</strong> <?= esc($_POST["tgl_lahir"] ?? "") ?></li>
            <li><strong>Jenis Kelamin:</strong> <?= esc($_POST["jenis_kelamin"] ?? "-") ?></li>
            <li><strong>Agama:</strong> <?= esc($_POST["agama"] ?? "-") ?></li>
            <li><strong>Hobi:</strong>
                <?php
                $hobiList = $_POST["hobi"] ?? [];
                echo !empty($hobiList) ? esc(implode(", ", $hobiList)) : "-";
                ?>
            </li>
            <li><strong>Alamat Lengkap:</strong> <?= nl2br(esc($_POST["alamat"] ?? "")) ?></li>
        </ul>
    <?php endif; ?>
</body>

</html>