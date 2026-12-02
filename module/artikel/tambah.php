<?php
$errors = [];
$judul = '';
$kategori = 'Teknologi';
$status = 'Draft';
$tagArr = [];
$isi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $tagArr = isset($_POST['tag']) && is_array($_POST['tag']) ? $_POST['tag'] : [];
    $isi = trim($_POST['isi'] ?? '');

    if ($judul === '') {
        $errors[] = 'Judul artikel wajib diisi.';
    }
    if ($kategori === '') {
        $errors[] = 'Kategori wajib dipilih.';
    }
    if ($status === '') {
        $errors[] = 'Status artikel wajib dipilih.';
    }
    if ($isi === '') {
        $errors[] = 'Isi artikel wajib diisi.';
    }

    if (empty($errors)) {
        $tagString = implode(', ', $tagArr);
        $db = new Database();
        $db->insertArtikel($judul, $kategori, $status, $tagString, $isi);
        $db->close();

        header('Location: /Lab10Web_php_oop/artikel/index');
        exit;
    }
}

$form = new Form('/Lab10Web_php_oop/artikel/tambah', 'Simpan Artikel');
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

<h2>Tambah Artikel</h2>
<?php if (!empty($errors)): ?>
    <div
        style="background:#ffebee; color:#c62828; border:1px solid #ef9a9a; padding:12px; border-radius:4px; margin-bottom:14px;">
        <strong>Gagal menyimpan:</strong>
        <ul style="margin:6px 0 0 18px;">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php $form->displayForm(); ?>
<p><a href="/Lab10Web_php_oop/artikel/index">&larr; Kembali ke Daftar Artikel</a></p>