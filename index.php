<?php

// Memuat class yang dibutuhkan oleh aplikasi.
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/MataKuliah.php';
require_once __DIR__ . '/controllers/MataKuliahController.php';

// Mengamankan teks sebelum ditampilkan di halaman HTML.
function h($data): string
{
    return htmlspecialchars((string) $data, ENT_QUOTES, 'UTF-8');
}

// Menyiapkan koneksi database, model, dan controller.
$database = new Database();
$pdo = $database->getConnection();
$model = new MataKuliah($pdo);
$controller = new MataKuliahController($model);

// Menentukan aksi yang diminta melalui parameter URL.
$action = (string) ($_GET['action'] ?? 'index');

// Meneruskan permintaan ke fungsi controller yang sesuai.
switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        $controller->index();
        break;
}
