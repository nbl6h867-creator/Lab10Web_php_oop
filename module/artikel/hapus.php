<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id_artikel'] ?? 0);
    if ($id > 0) {
        $db = new Database();
        $db->deleteArtikel($id);
        $db->close();
    }
}

header('Location: /Lab10Web_php_oop/artikel/index');
exit;