<?php
$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    echo '<p>ID kategori tidak valid. <a href="/Lab10Web_php_oop/kategori/index">Kembali</a></p>';
    return;
}

$db = new Database();
$data = $db->getKategoriById($id);

if (!$data) {
    $db->close();
    echo '<p>Kategori tidak ditemukan. <a href="/Lab10Web_php_oop/kategori/index">Kembali</a></p>';
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKategori = trim($_POST['nama_kategori'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($namaKategori !== '') {
        $db->updateKategori($id, $namaKategori, $keterangan);
        $db->close();

        header('Location: /Lab10Web_php_oop/kategori/index');
        exit;
    }
}
$db->close();

$form = new Form('/Lab10Web_php_oop/kategori/ubah?id=' . $id, 'Simpan Perubahan');
$form->addField('nama_kategori', 'Nama Kategori', 'text', [], true, $data['nama_kategori']);
$form->addField('keterangan', 'Keterangan', 'textarea', [], false, $data['keterangan']);
?>

<h2>Ubah Kategori</h2>
<?php $form->displayForm(); ?>
<p><a href="/Lab10Web_php_oop/kategori/index">&larr; Kembali ke Daftar Kategori</a></p>