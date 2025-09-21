<?php
// File: templates/main/pages/berita-content.php
?>

<div class="breadcrumbs">
    <div class="container">
        <h2>Berita & Kegiatan</h2>
    </div>
</div>
<section id="berita" class="alumni section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row mb-5">
            <?php if (!empty($articles)): ?>
            <?php foreach ($articles as $article): ?>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="alumni-card h-100">
                    <div class="alumni-image">
                        <img src="<?php echo BASE_URL . '/uploads/berita/' . htmlspecialchars($article->featured_image_url); ?>"
                            alt="<?php echo htmlspecialchars($article->title); ?>" class="img-fluid">
                    </div>
                    <div class="alumni-content">

                        <p class="alumni-class">
                            <?php echo htmlspecialchars($article->category_name ?? 'Tanpa Kategori'); ?></p>

                        <h4><?php echo htmlspecialchars($article->title); ?></h4>

                        <p class="alumni-position">
                            Oleh: <?php echo htmlspecialchars($article->author_name); ?> -
                            <time datetime="<?php echo date('Y-m-d', strtotime($article->created_at)); ?>">
                                <?php echo date('d M Y', strtotime($article->created_at)); ?>
                            </time>
                        </p>

                        <a href="berita-detail.php?slug=<?php echo $article->slug; ?>" class="read-more">Baca
                            Selengkapnya <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="col-12 text-center">
                <p>Belum ada berita yang dipublikasikan.</p>
            </div>
            <?php endif; ?>
        </div>

        <div class="row">
            <div class="col-12">
                <nav class="d-flex justify-content-center" aria-label="Page navigation">
                    <?php
                    // Memanggil fungsi pagination
                    if ($totalPages > 1) {
                        echo generate_pagination_links($currentPage, $totalPages, 'berita.php');
                    }
                    ?>
                </nav>
            </div>
        </div>

    </div>
</section>