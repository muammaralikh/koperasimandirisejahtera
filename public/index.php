<?php
// File: public/index.php
// Ini adalah "controller" untuk halaman utama (route root /).

// Langkah 1: Muat semua file aplikasi inti (konfigurasi, fungsi, dll.)
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/database.php';


// Langkah 2: Siapkan semua variabel yang dibutuhkan oleh template.
// Ini menggantikan @section('title', 'Beranda') di Blade.
// --- Siapkan Variabel untuk Template ---
$pageTitle = 'Beranda - Koperasi Karya Mandiri Sejahtera';
$pageDescription = 'Koperasi Karya Mandiri Sejahtera (KMS) adalah wadah pemberdayaan ekonomi masyarakat di Desa Dukuhwaluh dengan konsep integrated farming.';
$pageKeywords = 'KMS, Koperasi, Dukuhwaluh, Pertanian Terpadu, Labu Kuning, Waluh, Banyumas';
$currentPageForNav = 'beranda'; // Untuk menandai menu navigasi aktif
$contentView = 'main/pages/home.php'; // Path ke file konten spesifik untuk halaman ini

// Variabel ini memberitahu navbar link mana yang harus diberi class 'active'.
$currentPage = 'home';

// Variabel ini memberitahu layout utama, file konten mana yang harus dimuat.
$contentView = 'main/pages/home-content.php';

// Langkah 3: Panggil kerangka utama untuk menampilkan halaman.
// Ini menggantikan @extends('main.layout.main-layout') di Blade.
include __DIR__ . '/../templates/main/layouts/main-layout.php';