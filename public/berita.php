<?php
// File: public/berita.php

// Memuat file inti aplikasi
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/database.php';

// --- Logika Pagination & Pengambilan Data ---

// Tentukan berapa berita yang ingin ditampilkan per halaman
$itemsPerPage = 6; // Menampilkan 6 berita per halaman

// Ambil halaman saat ini dari URL, default-nya halaman 1
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) {
    $currentPage = 1;
}

// Hitung total berita di database
$totalItems = $pdo->query("SELECT count(id) FROM articles")->fetchColumn();

// Hitung total halaman yang dibutuhkan
$totalPages = ceil($totalItems / $itemsPerPage);

// Hitung nilai OFFSET untuk query SQL
$offset = ($currentPage - 1) * $itemsPerPage;

// Ambil data berita untuk halaman saat ini.
// Kita JOIN tabel articles dengan categories dan users untuk mendapatkan nama kategori dan nama penulis
$stmt = $pdo->prepare("
    SELECT
        articles.id,
        articles.title,
        articles.slug,
        articles.featured_image_url,
        articles.created_at,
        categories.name as category_name,
        users.full_name as author_name
    FROM
        articles
    LEFT JOIN
        categories ON articles.category_id = categories.id
    LEFT JOIN
        users ON articles.user_id = users.id
    ORDER BY
        articles.created_at DESC
    LIMIT ? OFFSET ?
");

$stmt->bindValue(1, $itemsPerPage, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$articles = $stmt->fetchAll(PDO::FETCH_OBJ);


// --- Siapkan Variabel untuk Template ---
$pageTitle = 'Berita & Kegiatan - ';
$metaDescription = 'Ikuti berita dan kegiatan terkini dari Koperasi Karya Mandiri Sejahtera.';
$metaKeywords = 'berita kms, kegiatan, acara, publikasi, artikel';
$currentPageForNav = 'publikasi'; // Untuk kelas 'active' di navigasi
$contentView = 'main/pages/berita-content.php'; // Path ke file view konten

// Memuat kerangka utama untuk merender halaman
include __DIR__ . '/../templates/main/layouts/main-layout.php';