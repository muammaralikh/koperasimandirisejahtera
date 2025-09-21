<?php
// File: public/admin/produk_form.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

// --- Logika untuk mode Tambah atau Edit ---

$mode = 'add'; // Default mode adalah 'add'
$product = null; // Data produk default adalah null
$pageTitle = 'Tambah Produk Baru'; // Judul halaman default

if (isset($_GET['id'])) {
    $mode = 'edit';
    $productId = $_GET['id'];
    $pageTitle = 'Edit Produk';

    // Ambil data asli dari database
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch(PDO::FETCH_OBJ);
    // ...
    // ------------------------------------

    // Jika data produk tidak ditemukan, bisa redirect atau tampilkan error
    if (!$product) {
        // Redirect ke halaman daftar produk dengan pesan error
        // header('Location: produk.php?error=not_found');
        // exit;
        die('Produk tidak ditemukan!'); // Untuk sementara
    }
}

// --- Siapkan Variabel untuk Template ---
$contentView = 'admin/pages/produk-form-content.php'; // Path ke file view konten

// Memuat kerangka utama admin untuk merender halaman
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';