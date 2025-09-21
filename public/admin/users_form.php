<?php
// File: public/admin/users_form.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../../app/bootstrap.php';
// require_once __DIR__ . '/../../app/database.php'; // Aktifkan jika sudah terhubung DB

// --- Logika untuk mode Tambah atau Edit ---

$mode = 'add';
$user = null;
$pageTitle = 'Tambah Admin Baru';

if (isset($_GET['id'])) {
    $mode = 'edit';
    $userId = $_GET['id'];
    $pageTitle = 'Edit Admin';

    // --- Data Dummy untuk Tampilan Edit ---
    $user = (object) [
        'id' => $userId,
        'full_name' => 'Ezar Satria (Contoh Edit)',
        'username' => 'ezar.satria'
    ];
    // ------------------------------------

    if (!$user) {
        die('Admin tidak ditemukan!');
    }
}

// --- Siapkan Variabel untuk Template ---
$contentView = 'admin/pages/users-form-content.php';

// Memuat kerangka utama admin
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';