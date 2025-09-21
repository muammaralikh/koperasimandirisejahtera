<?php
// File: public/admin/galeri_form.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../../app/bootstrap.php';
// require_once __DIR__ . '/../../app/database.php'; // Aktifkan jika sudah terhubung DB

// --- Logika untuk mode Tambah atau Edit ---

$mode = 'add';
$galleryItem = null;
$pageTitle = 'Tambah Foto Baru ke Galeri';

if (isset($_GET['id'])) {
    $mode = 'edit';
    $galleryId = $_GET['id'];
    $pageTitle = 'Edit Foto Galeri';

    // --- Data Dummy untuk Tampilan Edit ---
    $galleryItem = (object) [
        'id' => $galleryId,
        'title' => 'Kegiatan Pelatihan (Contoh Edit)',
        'image_url' => 's1.jpg' // Nama file gambar yang ada
    ];
    // ------------------------------------

    if (!$galleryItem) {
        die('Item galeri tidak ditemukan!');
    }
}

// --- Siapkan Variabel untuk Template ---
$contentView = 'admin/pages/galeri-form-content.php';

// Memuat kerangka utama admin
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';