<?php
$db = new Database();
$rows = $db->getAllKategori();
$db->close();
?>

<h2>Daftar Kategori</h2>
<a class="btn" href="/Lab10Web_php_oop/kategori/tambah">+ Tambah Kategori</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Kategori</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr>
                <td colspan="4">Belum ada data kategori.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td>
                        <?= (int) $row['id_kategori'] ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['keterangan'] ?: '-', ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td>
                        <a class="btn" href="/Lab10Web_php_oop/kategori/ubah?id=<?= (int) $row['id_kategori'] ?>">Ubah</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>