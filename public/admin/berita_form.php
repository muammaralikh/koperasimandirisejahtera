<?php
// File: public/admin/berita_form.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

// --- Logika untuk mode Tambah atau Edit ---

$mode = 'add';
$article = null;
$pageTitle = 'Tambah Berita Baru';

// --- Data Dummy untuk Kategori ---
// Nanti ini akan diambil dari tabel `categories`
$categories = [
    (object)['id' => 1, 'name' => 'Pelatihan'],
    (object)['id' => 2, 'name' => 'Inovasi'],
    (object)['id' => 3, 'name' => 'Kunjungan']
];
// ------------------------------------

if (isset($_GET['id'])) {
    $mode = 'edit';
    $articleId = $_GET['id'];
    $pageTitle = 'Edit Berita';

    // --- Data Dummy untuk Tampilan Edit ---
    $article = (object) [
        'id' => $articleId,
        'title' => 'Pelatihan Integrated Farming (Contoh Edit)',
        'category_id' => 1, // ID Kategori 'Pelatihan'
        'content' => 'Ini adalah isi konten dari berita tentang pelatihan integrated farming yang sedang diadakan...',
        'featured_image_url' => 's1.jpg'
    ];
    // ------------------------------------

    if (!$article) {
        die('Berita tidak ditemukan!');
    }
}

// --- Siapkan Variabel untuk Template ---
$contentView = 'admin/pages/berita-form-content.php';

// Memuat kerangka utama admin
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';