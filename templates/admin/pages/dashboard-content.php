<?php
// File: templates/admin/pages/dashboard-content.php
?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Selamat Datang di Panel Admin</h5>
        <p class="mb-0">
            Halo, <strong><?php echo htmlspecialchars($_SESSION['user_full_name'] ?? 'Admin'); ?></strong>!
            Gunakan menu di sebelah kiri untuk mengelola konten website Koperasi Mandiri Sejahtera.
        </p>
    </div>
</div>