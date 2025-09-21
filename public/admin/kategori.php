<?php
// File: public/admin/kategori.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../../app/bootstrap.php';

// --- Siapkan Variabel untuk Template ---
$pageTitle = 'Manajemen Kategori Berita - Admin Panel';
$contentView = 'admin/pages/kategori-content.php'; // Path ke file view konten

// Memuat kerangka utama admin untuk merender halaman
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';