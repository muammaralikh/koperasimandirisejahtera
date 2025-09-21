<?php
// File: templates/admin/pages/galeri-form-content.php
?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4"><?php echo $pageTitle; ?></h5>

        <form id="galleryForm" action="#" method="POST" enctype="multipart/form-data">

            <?php if ($mode === 'edit'): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($galleryItem->id); ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label for="galleryTitle" class="form-label">Judul / Keterangan (Opsional)</label>
                <input type="text" class="form-control" id="galleryTitle" name="title"
                    value="<?php echo htmlspecialchars($galleryItem->title ?? ''); ?>">
            </div>

            <div class="mb-4">
                <label for="galleryImage" class="form-label">File Gambar</label>
                <input class="form-control" type="file" id="galleryImage" name="image_url"
                    <?php echo ($mode === 'add') ? 'required' : ''; ?>>
                <?php if ($mode === 'edit' && !empty($galleryItem->image_url)): ?>
                <div class="mt-2">
                    <small>Gambar saat ini:</small><br>
                    <img src="<?php echo BASE_URL . '/uploads/galeri/' . htmlspecialchars($galleryItem->image_url); ?>"
                        alt="<?php echo htmlspecialchars($galleryItem->title); ?>" width="200"
                        class="img-thumbnail mt-1">
                    <p class="form-text">Kosongkan jika tidak ingin mengubah gambar.</p>
                </div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo ($mode === 'edit') ? 'Simpan Perubahan' : 'Tambah ke Galeri'; ?>
            </button>
            <a href="galeri.php" id="cancelButton" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const galleryForm = document.getElementById('galleryForm');
    let isDirty = false;

    galleryForm.addEventListener('input', () => {
        isDirty = true;
    });
    galleryForm.addEventListener('submit', () => {
        isDirty = false;
    });

    const navigationLinks = document.querySelectorAll('#sidebarnav a, #cancelButton');
    navigationLinks.forEach(link => {
        link.addEventListener('click', function(event) {
            if (isDirty) {
                event.preventDefault();
                if (confirm(
                        'Anda memiliki perubahan yang belum disimpan. Yakin ingin meninggalkan halaman?'
                        )) {
                    window.location.href = this.href;
                }
            }
        });
    });
});
</script>