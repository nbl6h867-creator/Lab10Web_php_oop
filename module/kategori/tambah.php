<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKategori = trim($_POST['nama_kategori'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($namaKategori === '') {
        $error = 'Nama kategori wajib diisi.';
    } else {
        $db = new Database();
        $db->insertKategori($namaKategori, $keterangan);
        $db->close();

        header('Location: /Lab10Web_php_oop/kategori/index');
        exit;
    }
}

$form = new Form('/Lab10Web_php_oop/kategori/tambah', 'Simpan Kategori');
$form->addField('nama_kategori', 'Nama Kategori', 'text', [], true);
$form->addField('keterangan', 'Keterangan', 'textarea');
?>

<h2>Tambah Kategori</h2>
<?php if ($error !== ''): ?>
    <p style="color:#c62828;"><strong>
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </strong></p>
<?php endif; ?>

<?php $form->displayForm(); ?>
<p><a href="/Lab10Web_php_oop/kategori/index">&larr; Kembali ke Daftar Kategori</a></p>