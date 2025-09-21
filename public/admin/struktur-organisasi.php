<?php
// File: public/admin/struktur-organisasi.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

// --- Logika Pengambilan Data ---
// Ambil data gambar bagan saat ini dari database.
// Karena kita tahu hanya ada satu baris dengan id=1.
$stmt = $pdo->query("SELECT image_url FROM organizational_chart WHERE id = 1");
$chart = $stmt->fetch(PDO::FETCH_OBJ);

// --- Siapkan Variabel untuk Template ---
$pageTitle = 'Manajemen Struktur Organisasi - Admin Panel';
$contentView = 'admin/pages/struktur-organisasi-content.php'; // Path ke file view konten

// Memuat kerangka utama admin untuk merender halaman
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';