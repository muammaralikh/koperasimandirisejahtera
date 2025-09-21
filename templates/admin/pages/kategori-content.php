<?php
// File: templates/admin/pages/kategori-content.php
?>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title fw-semibold">Manajemen Kategori Berita</h5>
            <a href="#" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Tambah Kategori
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nama Kategori</th>
                        <th scope="col">Slug</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Pelatihan</td>
                        <td>pelatihan</td>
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
                        <td>Inovasi</td>
                        <td>inovasi</td>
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
                        <td>Kunjungan</td>
                        <td>kunjungan</td>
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
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</div>