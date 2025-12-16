<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Edit User: <?= $user['username'] ?></h4>
                    <a href="<?= base_url('users') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> 
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- User Info Card -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body py-3">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>ID User:</strong> #<?= $user['id'] ?>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Username:</strong> <?= $user['username'] ?>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Role Saat Ini:</strong> 
                                            <?php
                                            $roleColors = [
                                                'admin' => 'danger',
                                                'librarian' => 'warning',
                                                'member' => 'success'
                                            ];
                                            $roleIcons = [
                                                'admin' => 'fas fa-crown',
                                                'librarian' => 'fas fa-user-tie',
                                                'member' => 'fas fa-user'
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $roleColors[$user['role']] ?>">
                                                <i class="<?= $roleIcons[$user['role']] ?>"></i>
                                                <?= ucfirst($user['role']) ?>
                                            </span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Dibuat:</strong> 
                                            <small><?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="<?= base_url('users/edit/' . $user['id']) ?>" id="editUserForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="username" class="form-label">
                                        <i class="fas fa-user"></i> Username <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           value="<?= old('username', $user['username']) ?>" required
                                           placeholder="Masukkan username">
                                    <div class="form-text">Username hanya boleh berisi huruf dan angka, minimal 3 karakter</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?= old('email', $user['email']) ?>" required
                                           placeholder="Masukkan email">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock"></i> Password Baru
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password" name="password" 
                                               placeholder="Kosongkan jika tidak ingin mengubah password">
                                        <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-text">Kosongkan jika tidak ingin mengubah password. Minimal 6 karakter jika diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">
                                        <i class="fas fa-lock"></i> Konfirmasi Password Baru
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                               placeholder="Konfirmasi password baru">
                                        <button type="button" class="btn btn-outline-secondary" id="toggleConfirmPassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label">
                                        <i class="fas fa-user-tag"></i> Role <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control" id="role" name="role" required>
                                        <?php foreach ($roles as $r): ?>
                                        <option value="<?= $r ?>" <?= old('role', $user['role']) === $r ? 'selected' : '' ?>>
                                            <?php
                                            $roleLabels = [
                                                'admin' => 'Administrator',
                                                'librarian' => 'Pustakawan',
                                                'member' => 'Anggota'
                                            ];
                                            echo $roleLabels[$r];
                                            ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Keterangan Role</label>
                                    <div class="card bg-light">
                                        <div class="card-body py-2">
                                            <div id="roleDescription">
                                                <?php
                                                $descriptions = [
                                                    'admin' => '<i class="fas fa-crown text-danger"></i> <strong>Administrator:</strong> Akses penuh ke semua fitur sistem, dapat mengelola user, buku, dan transaksi.',
                                                    'librarian' => '<i class="fas fa-user-tie text-warning"></i> <strong>Pustakawan:</strong> Dapat mengelola buku dan transaksi peminjaman, tetapi tidak dapat mengelola user.',
                                                    'member' => '<i class="fas fa-user text-success"></i> <strong>Anggota:</strong> Dapat melihat katalog buku dan melakukan peminjaman, akses terbatas.'
                                                ];
                                                ?>
                                                <small class="text-muted"><?= $descriptions[$user['role']] ?? '' ?></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="card bg-warning bg-opacity-10 border-warning">
                                    <div class="card-body py-2">
                                        <small class="text-warning">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            <strong>Peringatan:</strong> Mengubah role user akan mempengaruhi hak akses mereka ke sistem. 
                                            Pastikan Anda memahami konsekuensi perubahan yang dilakukan.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= base_url('users') ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <div>
                                <button type="button" class="btn btn-info me-2" 
                                        onclick="resetPassword(<?= $user['id'] ?>, '<?= $user['username'] ?>')">
                                    <i class="fas fa-key"></i> Reset Password
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update User
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Form for Reset Password -->
<form id="resetPasswordForm" method="POST" style="display: none;">
    <input type="hidden" name="action" value="reset_password">
</form>

<script>
// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function() {
    const password = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
    const confirmPassword = document.getElementById('confirm_password');
    const icon = this.querySelector('i');
    
    if (confirmPassword.type === 'password') {
        confirmPassword.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        confirmPassword.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

// Role description
const roleDescriptions = {
    'admin': '<i class="fas fa-crown text-danger"></i> <strong>Administrator:</strong> Akses penuh ke semua fitur sistem, dapat mengelola user, buku, dan transaksi.',
    'librarian': '<i class="fas fa-user-tie text-warning"></i> <strong>Pustakawan:</strong> Dapat mengelola buku dan transaksi peminjaman, tetapi tidak dapat mengelola user.',
    'member': '<i class="fas fa-user text-success"></i> <strong>Anggota:</strong> Dapat melihat katalog buku dan melakukan peminjaman, akses terbatas.'
};

document.getElementById('role').addEventListener('change', function() {
    const roleDescription = document.getElementById('roleDescription');
    const selectedRole = this.value;
    
    if (selectedRole && roleDescriptions[selectedRole]) {
        roleDescription.innerHTML = '<small class="text-muted">' + roleDescriptions[selectedRole] + '</small>';
    }
});

// Form validation
document.getElementById('editUserForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    // Jika password diisi, maka confirm password juga harus diisi dan cocok
    if (password !== '' || confirmPassword !== '') {
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Password dan Konfirmasi Password tidak cocok!');
            return false;
        }
        
        if (password.length < 6) {
            e.preventDefault();
            alert('Password minimal 6 karakter!');
            return false;
        }
    }
    
    return true;
});

// Password confirmation validation (real-time)
function validatePasswords() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const confirmPasswordField = document.getElementById('confirm_password');
    
    // Reset validation state
    confirmPasswordField.classList.remove('is-invalid', 'is-valid');
    
    if (password !== '' || confirmPassword !== '') {
        if (password !== confirmPassword) {
            confirmPasswordField.classList.add('is-invalid');
        } else if (password !== '') {
            confirmPasswordField.classList.add('is-valid');
        }
    }
}

document.getElementById('password').addEventListener('input', validatePasswords);
document.getElementById('confirm_password').addEventListener('input', validatePasswords);

// Reset password function
function resetPassword(userId, username) {
    if (confirm(`Apakah Anda yakin ingin mereset password user "${username}"?\n\nPassword akan direset ke default berdasarkan role.`)) {
        const form = document.getElementById('resetPasswordForm');
        form.action = '<?= base_url('users/reset-password/') ?>' + userId;
        form.submit();
    }
}
</script>

<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
}

.is-invalid {
    border-color: #dc3545;
}

.is-valid {
    border-color: #28a745;
}

.text-danger {
    color: #dc3545 !important;
}

.bg-warning.bg-opacity-10 {
    background-color: rgba(255, 193, 7, 0.1) !important;
}

.badge {
    font-size: 0.75em;
}
</style>
<?= $this->endSection() ?>