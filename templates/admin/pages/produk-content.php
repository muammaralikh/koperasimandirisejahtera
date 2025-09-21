<?php
// File: templates/admin/pages/produk-content.php (Revisi)
?>
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title fw-semibold">Manajemen Produk</h5>
            <a href="produk_form.php" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Tambah Produk</a>
        </div>

        <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['flash_message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_message']); // Hapus pesan setelah ditampilkan 
            ?>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="6" class="text-center">Belum ada produk.</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($products as $index => $product): ?>
                    <tr>
                        <th scope="row"><?php echo $offset + $index + 1; ?></th>
                        <td>
                            <?php if (!empty($product->photo_url)): ?>
                            <img src="<?php echo BASE_URL . '/uploads/produk/' . htmlspecialchars($product->photo_url); ?>"
                                alt="<?php echo htmlspecialchars($product->name); ?>" width="60" class="rounded">
                            <?php else: ?>
                            <small>No Image</small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($product->name); ?></td>
                        <td><?php echo htmlspecialchars(substr($product->description, 0, 50)) . '...'; ?></td>
                        <td><?php echo htmlspecialchars($product->stock); ?></td>
                        <td class="text-center">
                            <a href="produk_form.php?id=<?php echo $product->id; ?>" class="btn btn-warning btn-sm"><i
                                    class="ti ti-edit"></i> Edit</a>
                            <a href="produk_action.php?action=delete&id=<?php echo $product->id; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                <i class="ti ti-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-end">
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>