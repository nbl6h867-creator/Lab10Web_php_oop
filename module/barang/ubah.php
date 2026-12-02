<?php
$id = (int) ($_GET['id'] ?? ($segments[2] ?? 0));
if ($id <= 0) {
    echo '<p>ID barang tidak valid. <a href="/Lab10Web_php_oop/barang/index">Kembali</a></p>';
    return;
}

$db = new Database();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $harga_jual = (int) ($_POST['harga_jual'] ?? 0);
    $harga_beli = (int) ($_POST['harga_beli'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);
    $gambarBaru = null;

    if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] === UPLOAD_ERR_OK) {
        $filename = time() . '_' . str_replace(' ', '_', basename($_FILES['file_gambar']['name']));
        $destination = dirname(__DIR__, 2) . '/assets/gambar/' . $filename;
        if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $destination)) {
            $gambarBaru = $filename;
        }
    }

    if ($gambarBaru !== null) {
        $stmt = $db->prepare("UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ?, gambar = ? WHERE id_barang = ?");
        $stmt->bind_param('ssiiisi', $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambarBaru, $id);
    } else {
        $stmt = $db->prepare("UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ? WHERE id_barang = ?");
        $stmt->bind_param('ssiiii', $nama, $kategori, $harga_jual, $harga_beli, $stok, $id);
    }

    $stmt->execute();
    $stmt->close();
    $db->close();

    header('Location: /Lab10Web_php_oop/barang/index');
    exit;
}

$stmtSelect = $db->prepare("SELECT * FROM data_barang WHERE id_barang = ?");
$stmtSelect->bind_param('i', $id);
$stmtSelect->execute();
$resSelect = $stmtSelect->get_result();
$data = $resSelect->fetch_assoc();
$stmtSelect->close();
$db->close();

if (!$data) {
    echo '<p>Data barang tidak ditemukan. <a href="/Lab10Web_php_oop/barang/index">Kembali</a></p>';
    return;
}

$form = new Form('/Lab10Web_php_oop/barang/ubah?id=' . $id, 'Simpan Perubahan');
$form->addField('nama', 'Nama Barang', 'text', [], true, $data['nama']);
$form->addField('kategori', 'Kategori', 'select', [
    'Elektronik' => 'Elektronik',
    'Komputer' => 'Komputer',
    'Hand Phone' => 'Hand Phone'
], true, $data['kategori']);
$form->addField('harga_jual', 'Harga Jual', 'number', [], true, $data['harga_jual']);
$form->addField('harga_beli', 'Harga Beli', 'number', [], true, $data['harga_beli']);
$form->addField('stok', 'Stok', 'number', [], true, $data['stok']);
$form->addField('file_gambar', 'Ganti Gambar (Opsional)', 'file');
?>

<h2>Ubah Data Barang</h2>
<?php $form->displayForm(); ?>
<p><a href="/Lab10Web_php_oop/barang/index">&larr; Kembali ke Daftar Barang</a></p>