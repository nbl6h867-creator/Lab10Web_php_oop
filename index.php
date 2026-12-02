<?php
ob_start();
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

$path = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "index";

$routes = [
    "barang/index" => __DIR__ . "/module/barang/index.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah" => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus" => __DIR__ . "/module/barang/hapus.php",
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index" => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah" => __DIR__ . "/module/kategori/ubah.php",
];

$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo "<p>Rute <strong>" . htmlspecialchars($routeKey, ENT_QUOTES, 'UTF-8') . "</strong> tidak terdaftar dalam sistem.</p>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();