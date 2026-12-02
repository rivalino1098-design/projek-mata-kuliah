<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Informasi dasar halaman dan file tampilan. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Data Mata Kuliah</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="container">
        <h1>Sistem Manajemen Data Mata Kuliah</h1>

        <!-- Menampilkan pemberitahuan setelah aksi berhasil atau gagal. -->
        <?php if ($message !== null): ?>
            <div class="alert alert-success"><?= h($message) ?></div>
        <?php endif; ?>
        <?php if (isset($errorMessage)): ?>
            <div class="alert alert-error"><?= h($errorMessage) ?></div>
        <?php endif; ?>

        <!-- Tautan untuk membuka formulir penambahan data. -->
        <a class="button button-primary add-button" href="index.php?action=create">
            + Tambah Mata Kuliah
        </a>

        <div class="table-wrap">
            <!-- Tabel daftar data dan tombol tindakan untuk setiap baris. -->
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th>Program Studi</th>
                        <th>Smt</th>
                        <th>SKS</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($mataKuliah === []): ?>
                        <tr>
                            <td class="empty-state" colspan="8">Belum ada data.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mataKuliah as $index => $item): ?>
                            <tr>
                                <td><?= h($index + 1) ?></td>
                                <td><?= h($item['KodeMataKuliah']) ?></td>
                                <td><?= h($item['NamaMataKuliah']) ?></td>
                                <td><?= h($item['ProgramStudi']) ?></td>
                                <td><?= h($item['Semester']) ?></td>
                                <td><?= h($item['SKS']) ?></td>
                                <td>
                                    <span class="badge <?= $item['Status'] === 'Aktif' ? 'badge-active' : 'badge-inactive' ?>">
                                        <?= h($item['Status']) ?>
                                    </span>
                                </td>
                                <td class="actions">
                                    <a class="button button-edit"
                                       href="index.php?action=edit&amp;id=<?= h((int) $item['IdMataKuliah']) ?>">Edit</a>
                                    <a class="button button-delete"
                                       href="index.php?action=delete&amp;id=<?= h((int) $item['IdMataKuliah']) ?>"
                                       onclick="return confirm('Yakin ingin menghapus mata kuliah ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
