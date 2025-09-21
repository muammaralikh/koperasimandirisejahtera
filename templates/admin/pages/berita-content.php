<?php
// File: templates/admin/pages/berita-content.php
?>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title fw-semibold">Manajemen Berita & Kegiatan</h5>
            <a href="#" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Tambah Berita
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Judul Berita</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Penulis</th>
                        <th scope="col">Tanggal Publikasi</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Pelatihan Integrated Farming untuk Anggota Baru</td>
                        <td>Pelatihan</td>
                        <td>Admin KMS</td>
                        <td>2024-08-21</td>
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
                        <td>Pengembangan Varian Baru Olahan Labu Kuning</td>
                        <td>Inovasi</td>
                        <td>Admin KMS</td>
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
                    <tr>
                        <th scope="row">3</th>
                        <td>Kunjungan Studi Banding dari Kelompok Tani Desa Sebelah</td>
                        <td>Kunjungan</td>
                        <td>Admin KMS</td>
                        <td>2024-08-10</td>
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