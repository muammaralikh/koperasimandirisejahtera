<?php
// File: templates/admin/pages/berita-form-content.php
?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4"><?php echo $pageTitle; ?></h5>

        <form id="articleForm" action="#" method="POST" enctype="multipart/form-data">

            <?php if ($mode === 'edit'): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($article->id); ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label for="articleTitle" class="form-label">Judul Berita</label>
                <input type="text" class="form-control" id="articleTitle" name="title"
                    value="<?php echo htmlspecialchars($article->title ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="articleCategory" class="form-label">Kategori</label>
                <select class="form-select" id="articleCategory" name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category->id; ?>"
                        <?php echo (isset($article) && $article->category_id == $category->id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category->name); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="articleContent" class="form-label">Konten Berita</label>
                <textarea class="form-control" id="articleContent" name="content"
                    rows="10"><?php echo htmlspecialchars($article->content ?? ''); ?></textarea>
                <small class="form-text">Tips: Anda bisa menggunakan editor teks kaya (seperti TinyMCE) di sini nanti
                    agar lebih mudah formatnya.</small>
            </div>

            <div class="mb-4">
                <label for="articleImage" class="form-label">Gambar Utama (Featured Image)</label>
                <input class="form-control" type="file" id="articleImage" name="featured_image_url">
                <?php if ($mode === 'edit' && !empty($article->featured_image_url)): ?>
                <div class="mt-2">
                    <small>Gambar saat ini:</small><br>
                    <img src="<?php echo BASE_URL . '/uploads/berita/' . htmlspecialchars($article->featured_image_url); ?>"
                        alt="<?php echo htmlspecialchars($article->title); ?>" width="200" class="img-thumbnail mt-1">
                    <p class="form-text">Kosongkan jika tidak ingin mengubah gambar.</p>
                </div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo ($mode === 'edit') ? 'Simpan Perubahan' : 'Tambah Berita'; ?>
            </button>
            <a href="berita.php" id="cancelButton" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const articleForm = document.getElementById('articleForm');
    let isDirty = false;

    articleForm.addEventListener('input', () => {
        isDirty = true;
    });
    articleForm.addEventListener('submit', () => {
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