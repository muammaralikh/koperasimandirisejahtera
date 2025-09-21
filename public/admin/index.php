<?php
// File: public/admin/index.php

// Memuat file inti aplikasi
// Path disesuaikan untuk folder admin
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php'; 

// --- Logika Halaman Dashboard ---
// Saat ini belum ada logika yang kompleks, hanya menampilkan halaman.


// --- Siapkan Variabel untuk Template ---
$pageTitle = 'Dashboard - Admin Panel';
$contentView = 'admin/pages/dashboard-content.php'; // Path ke file view konten dashboard

// Memuat kerangka utama admin untuk merender halaman
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';