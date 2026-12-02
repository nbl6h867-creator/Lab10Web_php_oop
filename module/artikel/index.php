<?php
$db = new Database();
$rows = $db->getAllArtikel();
$db->close();
?>

<h2>Daftar Artikel</h2>
<a class="btn" href="/Lab10Web_php_oop/artikel/tambah">+ Tambah Artikel</a>

<table>
    <thead>
        <tr>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tag</th>
            <th>Isi Ringkas</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr>
                <td colspan="6">Belum ada data artikel.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['tag'] ?: '-', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars(mb_strimwidth($row['isi'], 0, 60, '...'), ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a class="btn" href="/Lab10Web_php_oop/artikel/ubah?id=<?= (int) $row['id_artikel'] ?>">Ubah</a>
                        <form method="POST" action="/Lab10Web_php_oop/artikel/hapus" style="display:inline;"
                            onsubmit="return confirm('Hapus artikel ini?');">
                            <input type="hidden" name="id_artikel" value="<?= (int) $row['id_artikel'] ?>">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>