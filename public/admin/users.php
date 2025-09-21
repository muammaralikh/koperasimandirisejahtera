<?php
// File: public/admin/users.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../../app/bootstrap.php';

// --- Siapkan Variabel untuk Template ---
$pageTitle = 'Manajemen Admin - Admin Panel';
$contentView = 'admin/pages/users-content.php'; // Path ke file view konten

// Memuat kerangka utama admin untuk merender halaman
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';