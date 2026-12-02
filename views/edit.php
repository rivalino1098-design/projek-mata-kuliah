<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Pengaturan halaman dan stylesheet formulir. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Kuliah</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="container form-container">
        <section class="form-card">
            <h1>Edit Mata Kuliah</h1>

            <!-- Menampilkan kesalahan validasi agar dapat diperbaiki pengguna. -->
            <?php if ($errors !== []): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= h($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Formulir mempertahankan ID dan nilai data yang sedang diedit. -->
            <form method="post" action="index.php?action=edit">
                <input type="hidden" name="id" value="<?= h($id) ?>">
                <div class="form-group">
                    <label for="kode">Kode</label>
                    <input type="text" id="kode" name="kode" maxlength="20" required
                           value="<?= h($formData['kode']) ?>">
                </div>
                <div class="form-group">
                    <label for="nama">Nama Mata Kuliah</label>
                    <input type="text" id="nama" name="nama" maxlength="100" required
                           value="<?= h($formData['nama']) ?>">
                </div>
                <div class="form-group">
                    <label for="prodi">Program Studi</label>
                    <select id="prodi" name="prodi" required>
                        <option value="">-- Pilih Program Studi --</option>
                        <?php foreach ($programStudi as $prodi): ?>
                            <option value="<?= h($prodi) ?>" <?= $formData['prodi'] === $prodi ? 'selected' : '' ?>>
                                <?= h($prodi) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="semester">Semester</label>
                        <input type="number" id="semester" name="semester" min="1" max="8" required
                               value="<?= h($formData['semester']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="sks">SKS</label>
                        <input type="number" id="sks" name="sks" min="1" max="6" required
                               value="<?= h($formData['sks']) ?>">
                    </div>
                </div>
                <fieldset class="form-group">
                    <legend>Status</legend>
                    <label class="radio-label">
                        <input type="radio" name="status" value="Aktif"
                            <?= $formData['status'] === 'Aktif' ? 'checked' : '' ?>> Aktif
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="status" value="Tidak Aktif"
                            <?= $formData['status'] === 'Tidak Aktif' ? 'checked' : '' ?>> Tidak Aktif
                    </label>
                </fieldset>
                <div class="form-actions">
                    <button class="button button-primary" type="submit">Simpan</button>
                    <a class="button button-cancel" href="index.php">Batal</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
