<?php
// File: templates/admin/pages/struktur-organisasi-content.php
?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Manajemen Struktur Organisasi</h5>
        <p class="mb-4">
            Unggah gambar bagan struktur organisasi baru di sini. Gambar ini akan ditampilkan di halaman "Tentang Kami"
            pada sisi pengunjung.
        </p>

        <form action="#" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="chartImage" class="form-label">Pilih Gambar Baru (format: .jpg, .png)</label>
                <input class="form-control" type="file" id="chartImage" name="chart_image" required>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="ti ti-upload me-1"></i> Unggah & Ganti Gambar
            </button>
        </form>

        <hr class="my-4">

        <h6 class="fw-semibold mb-3">Gambar Bagan Saat Ini:</h6>
        <?php if (isset($chart) && !empty($chart->image_url) && file_exists(__DIR__ . '/../../../public/uploads/struktur/' . $chart->image_url)): ?>
        <img src="<?php echo BASE_URL . '/uploads/struktur/' . htmlspecialchars($chart->image_url); ?>"
            alt="Bagan Struktur Organisasi" class="img-fluid rounded border" style="max-width: 100%;">
        <?php else: ?>
        <div class="alert alert-warning" role="alert">
            Gambar bagan struktur organisasi belum diunggah.
        </div>
        <?php endif; ?>

    </div>
</div>