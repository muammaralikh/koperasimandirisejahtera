<?php
// File: templates/admin/pages/kategori-form-content.php
?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4"><?php echo $pageTitle; ?></h5>

        <form id="categoryForm" action="#" method="POST">

            <?php if ($mode === 'edit'): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($category->id); ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label for="categoryName" class="form-label">Nama Kategori</label>
                <input type="text" class="form-control" id="categoryName" name="name"
                    value="<?php echo htmlspecialchars($category->name ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="categorySlug" class="form-label">Slug</label>
                <input type="text" class="form-control" id="categorySlug" name="slug"
                    value="<?php echo htmlspecialchars($category->slug ?? ''); ?>" required>
                <small class="form-text">Slug adalah versi URL-friendly dari nama (contoh:
                    pelatihan-integrated-farming). Gunakan huruf kecil dan hubungkan dengan tanda hubung (-).</small>
            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo ($mode === 'edit') ? 'Simpan Perubahan' : 'Tambah Kategori'; ?>
            </button>
            <a href="kategori.php" id="cancelButton" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryForm = document.getElementById('categoryForm');
    let isDirty = false;

    categoryForm.addEventListener('input', () => {
        isDirty = true;
    });
    categoryForm.addEventListener('submit', () => {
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