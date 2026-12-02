<?php

// Mengatur alur permintaan dan validasi data mata kuliah.
class MataKuliahController
{
    private MataKuliah $model;

    // Pilihan program studi yang dapat digunakan pada formulir.
    private array $programStudi = [
        'D3 Komputerisasi Akuntansi',
        'S1 Sistem Informasi',
        'S1 Rekayasa Perangkat Lunak',
    ];

    public function __construct(MataKuliah $model)
    {
        $this->model = $model;
    }

    // Menampilkan daftar mata kuliah dan pesan hasil aksi.
    public function index(): void
    {
        $mataKuliah = $this->model->getAll();
        $messages = [
            'created' => 'Data berhasil ditambahkan.',
            'updated' => 'Data berhasil diperbarui.',
            'deleted' => 'Data berhasil dihapus.',
        ];
        $message = $messages[$_GET['msg'] ?? ''] ?? null;

        require __DIR__ . '/../views/index.php';
    }

    // Menampilkan formulir dan memproses penambahan data baru.
    public function create(): void
    {
        $errors = [];
        $formData = $this->emptyFormData();
        $programStudi = $this->programStudi;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = $this->readFormData();
            $errors = $this->validate($formData);

            if ($errors === []) {
                try {
                    $this->model->create($formData);
                    $this->redirect('created');
                } catch (PDOException $exception) {
                    $errors[] = $this->databaseErrorMessage($exception);
                }
            }
        }

        require __DIR__ . '/../views/create.php';
    }

    // Memuat data lama dan memproses perubahan dari formulir.
    public function edit(): void
    {
        $id = (int) ($_SERVER['REQUEST_METHOD'] === 'POST'
            ? ($_POST['id'] ?? 0)
            : ($_GET['id'] ?? 0));
        $mataKuliah = $this->model->getById($id);

        if ($mataKuliah === null) {
            $this->redirect();
        }

        $errors = [];
        $formData = $this->formDataFromRow($mataKuliah);
        $programStudi = $this->programStudi;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = $this->readFormData();
            $errors = $this->validate($formData);

            if ($errors === []) {
                try {
                    $this->model->update($id, $formData);
                    $this->redirect('updated');
                } catch (PDOException $exception) {
                    $errors[] = $this->databaseErrorMessage($exception);
                }
            }
        }

        require __DIR__ . '/../views/edit.php';
    }

    // Menghapus data dan menampilkan pesan jika proses gagal.
    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        try {
            $this->model->delete($id);
            $this->redirect('deleted');
        } catch (PDOException $exception) {
            http_response_code(500);
            $mataKuliah = $this->model->getAll();
            $message = null;
            $errorMessage = 'Data mata kuliah gagal dihapus. Silakan coba kembali.';
            require __DIR__ . '/../views/index.php';
        }
    }

    // Menyediakan nilai awal untuk formulir tambah.
    private function emptyFormData(): array
    {
        return [
            'kode' => '',
            'nama' => '',
            'prodi' => '',
            'semester' => '',
            'sks' => '',
            'status' => 'Aktif',
        ];
    }

    // Membaca dan merapikan nilai yang dikirim dari formulir.
    private function readFormData(): array
    {
        return [
            'kode' => trim((string) ($_POST['kode'] ?? '')),
            'nama' => trim((string) ($_POST['nama'] ?? '')),
            'prodi' => trim((string) ($_POST['prodi'] ?? '')),
            'semester' => trim((string) ($_POST['semester'] ?? '')),
            'sks' => trim((string) ($_POST['sks'] ?? '')),
            'status' => (string) ($_POST['status'] ?? ''),
        ];
    }

    // Mengubah format baris database menjadi format formulir.
    private function formDataFromRow(array $row): array
    {
        return [
            'kode' => $row['KodeMataKuliah'],
            'nama' => $row['NamaMataKuliah'],
            'prodi' => $row['ProgramStudi'],
            'semester' => (string) $row['Semester'],
            'sks' => (string) $row['SKS'],
            'status' => $row['Status'],
        ];
    }

    // Memastikan setiap nilai sesuai aturan sebelum disimpan.
    private function validate(array $data): array
    {
        $errors = [];

        // Periksa nilai di server, meskipun form juga memiliki batasan HTML.
        if ($data['kode'] === '') {
            $errors[] = 'Kode mata kuliah wajib diisi.';
        } elseif (strlen($data['kode']) > 20) {
            $errors[] = 'Kode mata kuliah maksimal 20 karakter.';
        }

        if ($data['nama'] === '') {
            $errors[] = 'Nama mata kuliah wajib diisi.';
        } elseif (strlen($data['nama']) > 100) {
            $errors[] = 'Nama mata kuliah maksimal 100 karakter.';
        }

        if (!in_array($data['prodi'], $this->programStudi, true)) {
            $errors[] = 'Pilih program studi yang tersedia.';
        }

        if (
            filter_var($data['semester'], FILTER_VALIDATE_INT) === false
            || (int) $data['semester'] < 1
            || (int) $data['semester'] > 8
        ) {
            $errors[] = 'Semester harus berupa angka antara 1 dan 8.';
        }

        if (
            filter_var($data['sks'], FILTER_VALIDATE_INT) === false
            || (int) $data['sks'] < 1
            || (int) $data['sks'] > 6
        ) {
            $errors[] = 'SKS harus berupa angka antara 1 dan 6.';
        }

        if (!in_array($data['status'], ['Aktif', 'Tidak Aktif'], true)) {
            $errors[] = 'Pilih status Aktif atau Tidak Aktif.';
        }

        return $errors;
    }

    // Menampilkan pesan yang sesuai untuk kegagalan database.
    private function databaseErrorMessage(PDOException $exception): string
    {
        if ($exception->getCode() === '23000') {
            return 'Kode atau nama mata kuliah sudah digunakan. Gunakan nilai yang berbeda.';
        }

        return 'Data gagal disimpan. Silakan coba kembali.';
    }

    // Mengalihkan pengguna setelah aksi selesai diproses.
    private function redirect(string $message = ''): void
    {
        $url = 'index.php';
        if ($message !== '') {
            $url .= '?msg=' . rawurlencode($message);
        }

        header('Location: ' . $url);
        exit;
    }

}
