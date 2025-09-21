<?php
// File: public/about.php

// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../app/bootstrap.php';

// Langkah 2: Siapkan semua variabel yang dibutuhkan oleh template
// --- Siapkan Variabel untuk Template ---
$pageTitle = 'Profil, Visi & Misi - ';
$metaDescription = 'Profil lengkap serta visi dan misi Koperasi Karya Mandiri Sejahtera dalam memberdayakan masyarakat Desa Dukuhwaluh.';
$metaKeywords = 'profil kms, visi misi, tentang kami, integrated farming';
$currentPageForNav = 'tentang-kami'; // Untuk kelas 'active' di navigasi
$contentView = 'main/pages/profil-content.php'; // Path ke file view konten

// Variabel ini memberitahu navbar menu mana yang harus aktif.
// 'profil-pku' termasuk dalam grup $profilPages di navbar.php

// Variabel ini memberitahu layout utama, file konten mana yang harus dimuat.
$contentView = 'main/pages/profil-pku-content.php';

// Langkah 3: Panggil kerangka utama untuk menampilkan halaman.
include __DIR__ . '/../templates/main/layouts/main-layout.php';