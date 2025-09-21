<?php
// File: public/admin/kategori_form.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../../app/bootstrap.php';
// require_once __DIR__ . '/../../app/database.php'; // Aktifkan jika sudah terhubung DB

// --- Logika untuk mode Tambah atau Edit ---

$mode = 'add';
$category = null;
$pageTitle = 'Tambah Kategori Baru';

if (isset($_GET['id'])) {
    $mode = 'edit';
    $categoryId = $_GET['id'];
    $pageTitle = 'Edit Kategori';

    // --- Data Dummy untuk Tampilan Edit ---
    $category = (object) [
        'id' => $categoryId,
        'name' => 'Pelatihan (Contoh Edit)',
        'slug' => 'pelatihan-contoh-edit'
    ];
    // ------------------------------------

    if (!$category) {
        die('Kategori tidak ditemukan!');
    }
}

// --- Siapkan Variabel untuk Template ---
$contentView = 'admin/pages/kategori-form-content.php';

// Memuat kerangka utama admin
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';