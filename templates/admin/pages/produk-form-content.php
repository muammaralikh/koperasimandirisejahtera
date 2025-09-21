<?php
// File: templates/admin/pages/produk-form-content.php
?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4"><?php echo $pageTitle; ?></h5>

        <form id="productForm" action="produk_action.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $mode; ?>">
            <?php if ($mode === 'edit'): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($product->id); ?>">
            <input type="hidden" name="existing_photo" value="<?php echo htmlspecialchars($product->photo_url); ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label for="productName" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="productName" name="name"
                    value="<?php echo htmlspecialchars($product->name ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="productDescription" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="productDescription" name="description"
                    rows="4"><?php echo htmlspecialchars($product->description ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="productStock" class="form-label">Stok</label>
                <input type="number" class="form-control" id="productStock" name="stock"
                    value="<?php echo htmlspecialchars($product->stock ?? '0'); ?>" required>
            </div>

            <div class="mb-4">
                <label for="productPhoto" class="form-label">Foto Produk</label>
                <input class="form-control" type="file" id="productPhoto" name="photo_url">
                <?php if ($mode === 'edit' && !empty($product->photo_url)): ?>
                <div class="mt-2">
                    <small>Foto saat ini:</small><br>
                    <img src="<?php echo BASE_URL . '/uploads/produk/' . htmlspecialchars($product->photo_url); ?>"
                        alt="<?php echo htmlspecialchars($product->name); ?>" width="150" class="img-thumbnail mt-1">
                    <p class="form-text">Kosongkan jika tidak ingin mengubah foto.</p>
                </div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo ($mode === 'edit') ? 'Simpan Perubahan' : 'Tambah Produk'; ?>
            </button>
            <a href="produk.php" id="cancelButton" class="btn btn-outline-secondary">Batal</a>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const productForm = document.getElementById('productForm');
    let isDirty = false;

    // 1. Tandai form sebagai 'kotor' (berubah) jika ada input
    productForm.addEventListener('input', () => {
        isDirty = true;
    });

    // 2. Saat form di-submit, nonaktifkan penanda agar tidak ada peringatan
    productForm.addEventListener('submit', () => {
        isDirty = false;
    });

    // 3. Tambahkan event listener ke SEMUA link di dalam sidebar dan tombol Batal
    const navigationLinks = document.querySelectorAll('#sidebarnav a, #cancelButton');

    navigationLinks.forEach(link => {
        link.addEventListener('click', function(event) {
            // Jika form sudah berubah, tampilkan konfirmasi
            if (isDirty) {
                // Mencegah link langsung pindah halaman
                event.preventDefault();

                const userConfirmed = confirm(
                    'Anda memiliki perubahan yang belum disimpan. Apakah Anda yakin ingin meninggalkan halaman ini?'
                );

                // Jika user menekan "OK", maka lanjutkan ke link tujuan
                if (userConfirmed) {
                    window.location.href = this.href;
                }
                // Jika user menekan "Cancel", tidak terjadi apa-apa
            }
        });
    });
});
</script>