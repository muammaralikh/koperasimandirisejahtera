<?php
// File: public/admin/galeri.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../../app/bootstrap.php';

// --- Siapkan Variabel untuk Template ---
$pageTitle = 'Manajemen Galeri - Admin Panel';
$contentView = 'admin/pages/galeri-content.php'; // Path ke file view konten

// Memuat kerangka utama admin untuk merender halaman
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';