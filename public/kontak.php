<?php
// File: public/kontak.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../app/bootstrap.php';

// --- Siapkan Variabel untuk Template ---
$pageTitle = 'Kontak Kami - ' ;
$metaDescription = 'Hubungi Koperasi Karya Mandiri Sejahtera (KMS) melalui telepon, email, atau kunjungi langsung lokasi kami di Desa Dukuhwaluh.';
$metaKeywords = 'kontak kms, alamat kms, telepon, email, google maps';
$currentPageForNav = 'kontak'; // Untuk kelas 'active' di navigasi
$contentView = 'main/pages/kontak-content.php'; // Path ke file view konten

// Memuat kerangka utama untuk merender halaman
include __DIR__ . '/../templates/main/layouts/main-layout.php';