<?php
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $harga_jual = (int) ($_POST['harga_jual'] ?? 0);
    $harga_beli = (int) ($_POST['harga_beli'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);
    $gambar = null;

    if ($nama === '') {
        $error = 'Nama barang wajib diisi.';
    } else {
        if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] === UPLOAD_ERR_OK) {
            $filename = time() . '_' . str_replace(' ', '_', basename($_FILES['file_gambar']['name']));
            $destination = dirname(__DIR__, 2) . '/assets/gambar/' . $filename;
            if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $destination)) {
                $gambar = $filename;
            }
        }

        $db = new Database();
        $stmt = $db->prepare("INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssiiis', $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar);
        $stmt->execute();
        $stmt->close();
        $db->close();

        header('Location: /Lab10Web_php_oop/barang/index');
        exit;
    }
}

$form = new Form('/Lab10Web_php_oop/barang/tambah', 'Simpan Barang');
$form->addField('nama', 'Nama Barang', 'text', [], true);
$form->addField('kategori', 'Kategori', 'select', [
    'Elektronik' => 'Elektronik',
    'Komputer' => 'Komputer',
    'Hand Phone' => 'Hand Phone'
], true);
$form->addField('harga_jual', 'Harga Jual', 'number', [], true);
$form->addField('harga_beli', 'Harga Beli', 'number', [], true);
$form->addField('stok', 'Stok', 'number', [], true);
$form->addField('file_gambar', 'Gambar Barang', 'file');
?>

<h2>Tambah Data Barang</h2>
<?php if ($error !== ''): ?>
    <p style="color:#c62828;"><strong><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></strong></p>
<?php endif; ?>

<?php $form->displayForm(); ?>
<p><a href="/Lab10Web_php_oop/barang/index">&larr; Kembali ke Daftar Barang</a></p>