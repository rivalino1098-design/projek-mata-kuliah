<?php

// Menyediakan operasi database untuk data mata kuliah.
class MataKuliah
{
    private PDO $pdo;

    // Menyimpan koneksi database yang diberikan aplikasi.
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Mengambil seluruh data mata kuliah berdasarkan urutan ID.
    public function getAll(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM mata_kuliah ORDER BY IdMataKuliah ASC'
        );
        $statement->execute();

        return $statement->fetchAll();
    }

    // Mencari satu mata kuliah berdasarkan ID.
    public function getById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM mata_kuliah WHERE IdMataKuliah = :id'
        );
        $statement->execute(['id' => $id]);
        $mataKuliah = $statement->fetch();

        return $mataKuliah === false ? null : $mataKuliah;
    }

    // Menambahkan data baru dengan parameter query terikat.
    public function create(array $data): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO mata_kuliah
                (KodeMataKuliah, NamaMataKuliah, ProgramStudi, Semester, SKS, Status)
             VALUES
                (:kode, :nama, :prodi, :semester, :sks, :status)'
        );
        $statement->execute([
            'kode' => $data['kode'],
            'nama' => $data['nama'],
            'prodi' => $data['prodi'],
            'semester' => $data['semester'],
            'sks' => $data['sks'],
            'status' => $data['status'],
        ]);
    }

    // Memperbarui data yang memiliki ID tertentu.
    public function update(int $id, array $data): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE mata_kuliah
             SET KodeMataKuliah = :kode,
                 NamaMataKuliah = :nama,
                 ProgramStudi = :prodi,
                 Semester = :semester,
                 SKS = :sks,
                 Status = :status
             WHERE IdMataKuliah = :id'
        );
        $statement->execute([
            'id' => $id,
            'kode' => $data['kode'],
            'nama' => $data['nama'],
            'prodi' => $data['prodi'],
            'semester' => $data['semester'],
            'sks' => $data['sks'],
            'status' => $data['status'],
        ]);
    }

    // Menghapus data mata kuliah berdasarkan ID.
    public function delete(int $id): void
    {
        $statement = $this->pdo->prepare(
            'DELETE FROM mata_kuliah WHERE IdMataKuliah = :id'
        );
        $statement->execute(['id' => $id]);
    }
}
