<?php
// File: public/produk.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/database.php'; // Pastikan koneksi DB dan fungsi dimuat

// --- Logika Pagination & Pengambilan Data ---

// Tentukan berapa produk yang ingin ditampilkan per halaman
$itemsPerPage = 6; // Kita set 6 produk per halaman (2 baris x 3 kolom)

// Ambil halaman saat ini dari URL (misal: produk.php?page=2), default-nya halaman 1
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) {
    $currentPage = 1;
}

// Hitung total produk di database untuk kalkulasi jumlah halaman
$totalItems = $pdo->query("SELECT count(id) FROM products")->fetchColumn();

// Hitung total halaman yang dibutuhkan
$totalPages = ceil($totalItems / $itemsPerPage);

// Hitung nilai OFFSET untuk query SQL berdasarkan halaman saat ini
$offset = ($currentPage - 1) * $itemsPerPage;

// Ambil data produk untuk halaman yang sedang aktif saja
$stmt = $pdo->prepare("SELECT * FROM products ORDER BY name ASC LIMIT ? OFFSET ?");
// Bind value untuk keamanan
$stmt->bindValue(1, $itemsPerPage, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_OBJ);


// --- Siapkan Variabel untuk Template ---
$pageTitle = 'Produk Kami - ' ;
$metaDescription = 'Lihat berbagai produk olahan unggulan berbasis labu kuning (waluh) dari Koperasi Karya Mandiri Sejahtera.';
$metaKeywords = 'produk kms, donut waluh, nastar waluh, bolu waluh, pie waluh';
$currentPageForNav = 'produk'; // Untuk kelas 'active' di navigasi
$contentView = 'main/pages/produk-content.php'; // Path ke file view konten

// Memuat kerangka utama untuk merender halaman
include __DIR__ . '/../templates/main/layouts/main-layout.php';