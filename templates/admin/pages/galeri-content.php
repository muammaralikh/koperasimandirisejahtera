<?php
// File: templates/admin/pages/galeri-content.php
?>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title fw-semibold">Manajemen Galeri</h5>
            <a href="#" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Tambah Foto
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Judul/Keterangan</th>
                        <th scope="col">Tanggal Upload</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>
                            <a href="<?php echo BASE_URL_ADMIN; ?>/images/products/s1.jpg" data-toggle="lightbox">
                                <img src="<?php echo BASE_URL_ADMIN; ?>/images/products/s1.jpg" alt="Foto Kegiatan 1"
                                    width="100" class="rounded">
                            </a>
                        </td>
                        <td>Kegiatan Pelatihan Integrated Farming</td>
                        <td>2024-08-20</td>
                        <td class="text-center">
                            <a href="#" class="btn btn-warning btn-sm">
                                <i class="ti ti-edit"></i> Edit
                            </a>
                            <a href="#" class="btn btn-danger btn-sm">
                                <i class="ti ti-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">2</th>
                        <td>
                            <a href="<?php echo BASE_URL_ADMIN; ?>/images/products/s2.jpg" data-toggle="lightbox">
                                <img src="<?php echo BASE_URL_ADMIN; ?>/images/products/s2.jpg" alt="Foto Kegiatan 2"
                                    width="100" class="rounded">
                            </a>
                        </td>
                        <td>Panen Perdana Labu Kuning</td>
                        <td>2024-08-18</td>
                        <td class="text-center">
                            <a href="#" class="btn btn-warning btn-sm">
                                <i class="ti ti-edit"></i> Edit
                            </a>
                            <a href="#" class="btn btn-danger btn-sm">
                                <i class="ti ti-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">3</th>
                        <td>
                            <a href="<?php echo BASE_URL_ADMIN; ?>/images/products/s3.jpg" data-toggle="lightbox">
                                <img src="<?php echo BASE_URL_ADMIN; ?>/images/products/s3.jpg" alt="Foto Produk Baru"
                                    width="100" class="rounded">
                            </a>
                        </td>
                        <td>Produk Baru: Pie Waluh Special</td>
                        <td>2024-08-15</td>
                        <td class="text-center">
                            <a href="#" class="btn btn-warning btn-sm">
                                <i class="ti ti-edit"></i> Edit
                            </a>
                            <a href="#" class="btn btn-danger btn-sm">
                                <i class="ti ti-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav aria-label="Page navigation example" class="mt-4">
            <ul class="pagination justify-content-end">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</div>