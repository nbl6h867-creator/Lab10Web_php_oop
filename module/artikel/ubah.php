<?php
$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    echo '<p>ID artikel tidak valid. <a href="/Lab10Web_php_oop/artikel/index">Kembali</a></p>';
    return;
}

$db = new Database();
$data = $db->getArtikelById($id);

if (!$data) {
    $db->close();
    echo '<p>Artikel tidak ditemukan. <a href="/Lab10Web_php_oop/artikel/index">Kembali</a></p>';
    return;
}

$errors = [];
$judul = $data['judul'];
$kategori = $data['kategori'];
$status = $data['status'];
$tagArr = $data['tag'] !== '' ? explode(', ', $data['tag']) : [];
$isi = $data['isi'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $tagArr = isset($_POST['tag']) && is_array($_POST['tag']) ? $_POST['tag'] : [];
    $isi = trim($_POST['isi'] ?? '');

    if ($judul === '')
        $errors[] = 'Judul artikel wajib diisi.';
    if ($isi === '')
        $errors[] = 'Isi artikel wajib diisi.';

    if (empty($errors)) {
        $tagString = implode(', ', $tagArr);
        $db->updateArtikel($id, $judul, $kategori, $status, $tagString, $isi);
        $db->close();

        header('Location: /Lab10Web_php_oop/artikel/index');
        exit;
    }
}
$db->close();

$form = new Form('/Lab10Web_php_oop/artikel/ubah?id=' . $id, 'Simpan Perubahan');
$form->addField('judul', 'Judul Artikel *', 'text', [], false, $judul);
$form->addField('kategori', 'Kategori *', 'select', [
    'Teknologi' => 'Teknologi',
    'Pemrograman' => 'Pemrograman',
    'Tutorial' => 'Tutorial'
], false, $kategori);
$form->addField('status', 'Status *', 'radio', [
    'Draft' => 'Draft',
    'Publish' => 'Publish'
], false, $status);
$form->addField('tag', 'Tag', 'checkbox', [
    'PHP' => 'PHP',
    'OOP' => 'OOP',
    'MySQL' => 'MySQL'
], false, $tagArr);
$form->addField('isi', 'Isi Artikel *', 'textarea', [], false, $isi);
?>

<h2>Ubah Artikel</h2>
<?php if (!empty($errors)): ?>
    <div
        style="background:#ffebee; color:#c62828; border:1px solid #ef9a9a; padding:12px; border-radius:4px; margin-bottom:14px;">
        <ul style="margin:0 0 0 18px;">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php $form->displayForm(); ?>
<p><a href="/Lab10Web_php_oop/artikel/index">&larr; Kembali ke Daftar Artikel</a></p>