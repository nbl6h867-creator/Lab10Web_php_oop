<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id_barang'] ?? 0);
    if ($id > 0) {
        $db = new Database();
        $stmt = $db->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        $db->close();
    }
}

header('Location: /Lab10Web_php_oop/barang/index');
exit;