<?php
$db = new Database();
$result = $db->query("SELECT id_barang, nama, kategori, harga_jual, harga_beli, stok, gambar FROM data_barang ORDER BY id_barang DESC");
$rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$db->close();
?>

<h2>Daftar Data Barang</h2>
<a class="btn" href="/Lab10Web_php_oop/barang/tambah">+ Tambah Barang</a>

<table>
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr>
                <td colspan="7">Belum ada data barang.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img class="thumb-barang"
                                src="/Lab10Web_php_oop/assets/gambar/<?= htmlspecialchars($row['gambar'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="Gambar">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>Rp <?= number_format((int) $row['harga_beli'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format((int) $row['harga_jual'], 0, ',', '.') ?></td>
                    <td><?= (int) $row['stok'] ?></td>
                    <td>
                        <a class="btn" href="/Lab10Web_php_oop/barang/ubah?id=<?= (int) $row['id_barang'] ?>">Ubah</a>
                        <form method="POST" action="/Lab10Web_php_oop/barang/hapus" style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                            <input type="hidden" name="id_barang" value="<?= (int) $row['id_barang'] ?>">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>