<?php
// File: public/admin/produk_action.php

// Memuat file inti dan koneksi database
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

// Cek Aksi Hapus (dikirim via GET)
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil nama file foto untuk dihapus dari server
    $stmt = $pdo->prepare("SELECT photo_url FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_OBJ);

    if ($product && !empty($product->photo_url)) {
        $photo_path = __DIR__ . '/../uploads/produk/' . $product->photo_url;
        if (file_exists($photo_path)) {
            unlink($photo_path); // Hapus file gambar
        }
    }

    // Query DELETE dari database
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    $_SESSION['flash_message'] = "Produk berhasil dihapus!";
    header('Location: produk.php');
    exit;
}

// Cek Aksi Tambah atau Edit (dikirim via POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $stock = $_POST['stock'];
        $photo_name = null;

        if (isset($_FILES['photo_url']) && $_FILES['photo_url']['error'] === UPLOAD_ERR_OK) {
            $photo_tmp_name = $_FILES['photo_url']['tmp_name'];
            $photo_name = time() . '_' . basename($_FILES['photo_url']['name']);
            move_uploaded_file($photo_tmp_name, __DIR__ . '/../uploads/produk/' . $photo_name);
        }

        $stmt = $pdo->prepare("INSERT INTO products (name, description, stock, photo_url) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $description, $stock, $photo_name]);

        $_SESSION['flash_message'] = "Produk berhasil ditambahkan!";
        header('Location: produk.php');
        exit;
    }

    if ($action === 'edit') {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $stock = $_POST['stock'];
        $photo_name = $_POST['existing_photo'];

        if (isset($_FILES['photo_url']) && $_FILES['photo_url']['error'] === UPLOAD_ERR_OK) {
            if (!empty($photo_name) && file_exists(__DIR__ . '/../uploads/produk/' . $photo_name)) {
                unlink(__DIR__ . '/../uploads/produk/' . $photo_name);
            }
            $photo_tmp_name = $_FILES['photo_url']['tmp_name'];
            $photo_name = time() . '_' . basename($_FILES['photo_url']['name']);
            move_uploaded_file($photo_tmp_name, __DIR__ . '/../uploads/produk/' . $photo_name);
        }

        $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, stock = ?, photo_url = ? WHERE id = ?");
        $stmt->execute([$name, $description, $stock, $photo_name, $id]);

        $_SESSION['flash_message'] = "Produk berhasil diperbarui!";
        header('Location: produk.php');
        exit;
    }
}

// Jika tidak ada aksi yang cocok, redirect kembali
header('Location: produk.php');
exit;