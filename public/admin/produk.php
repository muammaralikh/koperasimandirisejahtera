<?php

// Memuat file inti aplikasi
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

// --- Logika Pagination & Pengambilan Data dari DB ---
$itemsPerPage = 5;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($currentPage - 1) * $itemsPerPage;

$totalItems = $pdo->query("SELECT count(id) FROM products")->fetchColumn();
$totalPages = ceil($totalItems / $itemsPerPage);

$stmt = $pdo->prepare("SELECT * FROM products ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $itemsPerPage, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_OBJ);

// --- Siapkan Variabel untuk Template ---
$pageTitle = 'Manajemen Produk - Admin Panel';
$contentView = 'admin/pages/produk-content.php';

// Memuat kerangka utama admin
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';