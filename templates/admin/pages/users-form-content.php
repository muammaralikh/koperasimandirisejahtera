<?php
// File: templates/admin/pages/users-form-content.php
?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4"><?php echo $pageTitle; ?></h5>

        <form id="userForm" action="#" method="POST">

            <?php if ($mode === 'edit'): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($user->id); ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label for="fullName" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="fullName" name="full_name"
                    value="<?php echo htmlspecialchars($user->full_name ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username"
                    value="<?php echo htmlspecialchars($user->username ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                    <?php echo ($mode === 'add') ? 'required' : ''; ?>>
                <?php if ($mode === 'edit'): ?>
                <small class="form-text">Kosongkan jika tidak ingin mengubah password.</small>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="confirmPassword" class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" id="confirmPassword" name="confirm_password"
                    <?php echo ($mode === 'add') ? 'required' : ''; ?>>
            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo ($mode === 'edit') ? 'Simpan Perubahan' : 'Tambah Admin'; ?>
            </button>
            <a href="users.php" id="cancelButton" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const userForm = document.getElementById('userForm');
    let isDirty = false;

    userForm.addEventListener('input', () => {
        isDirty = true;
    });
    userForm.addEventListener('submit', () => {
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