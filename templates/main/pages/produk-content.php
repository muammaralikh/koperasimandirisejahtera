<?php
// File: templates/main/pages/produk-content.php
?>

<div class="breadcrumbs">
    <div class="container">
        <h2>Produk Unggulan Kami</h2>
    </div>
</div>
<section id="produk-kami" class="news-posts section">
    <div class="container">
        <div class="row gy-4">

            <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
            <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <article>

                    <div class="post-img">
                        <img src="<?php echo BASE_URL . '/uploads/produk/' . htmlspecialchars($product->photo_url); ?>"
                            alt="<?php echo htmlspecialchars($product->name); ?>" class="img-fluid">
                    </div>

                    <p class="post-category">Stok: <?php echo htmlspecialchars($product->stock); ?></p>

                    <h2 class="title">
                        <a><?php echo htmlspecialchars($product->name); ?></a>
                    </h2>

                </article>
            </div><?php endforeach; ?>
            <?php else: ?>
            <div class="col-12 text-center">
                <p>Belum ada produk yang ditambahkan.</p>
            </div>
            <?php endif; ?>

        </div>
    </div>
</section>
<section id="pagination-produk" class="pagination-2 section">
    <div class="container">
        <nav class="d-flex justify-content-center" aria-label="Page navigation">
            <?php
            // Memanggil fungsi pagination dari app/functions.php
            // Fungsi ini akan secara otomatis membuat link halaman yang benar
            if ($totalPages > 1) {
                echo generate_pagination_links($currentPage, $totalPages, 'produk.php');
            }
            ?>
        </nav>
    </div>
</section>