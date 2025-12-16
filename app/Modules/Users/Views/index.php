<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Kelola User</h4>
                    <a href="<?= base_url('users/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah User
                    </a>
                </div>
                <div class="card-body">
                    <!-- Search & Filter Form -->
                    <form method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Cari username atau email..." value="<?= $search ?>">
                            </div>
                            <div class="col-md-3">
                                <select class="form-control" name="role">
                                    <option value="">Semua Role</option>
                                    <?php foreach ($roles as $r): ?>
                                    <option value="<?= $r ?>" <?= $role === $r ? 'selected' : '' ?>>
                                        <?= ucfirst($r) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                            </div>
                            <div class="col-md-2">
                                <a href="<?= base_url('users') ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Dibuat</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-users fa-3x mb-3 d-block"></i>
                                        Tidak ada user yang ditemukan
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($users as $user): ?>
                                    <tr <?= $user['id'] == session()->get('user_id') ? 'class="table-info"' : '' ?>>
                                        <td><?= $user['id'] ?></td>
                                        <td>
                                            <?= $user['username'] ?>
                                            <?php if ($user['id'] == session()->get('user_id')): ?>
                                                <span class="badge bg-info ms-1">Anda</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $user['email'] ?></td>
                                        <td>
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
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('d/m/Y H:i', strtotime($user['created_at'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check"></i> Aktif
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($user['id'] != session()->get('user_id')): ?>
                                            <div class="btn-group" role="group">
                                                <a href="<?= base_url('users/edit/' . $user['id']) ?>" 
                                                   class="btn btn-sm btn-warning" title="Edit User">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <button type="button" class="btn btn-sm btn-info" 
                                                        title="Reset Password"
                                                        onclick="resetPassword(<?= $user['id'] ?>, '<?= $user['username'] ?>')">
                                                    <i class="fas fa-key"></i>
                                                </button>
                                                
                                                <button type="button" class="btn btn-sm btn-danger" 
                                                        title="Hapus User"
                                                        onclick="deleteUser(<?= $user['id'] ?>, '<?= $user['username'] ?>')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                            <?php else: ?>
                                                <span class="text-muted">
                                                    <i class="fas fa-lock"></i> Akun Anda
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Info Card -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 text-center">
                                            <div class="h5 text-primary mb-0"><?= count($users) ?></div>
                                            <small class="text-muted">Total User</small>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <div class="h5 text-danger mb-0">
                                                <?= count(array_filter($users, function($u) { return $u['role'] === 'admin'; })) ?>
                                            </div>
                                            <small class="text-muted">Admin</small>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <div class="h5 text-warning mb-0">
                                                <?= count(array_filter($users, function($u) { return $u['role'] === 'librarian'; })) ?>
                                            </div>
                                            <small class="text-muted">Librarian</small>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <div class="h5 text-success mb-0">
                                                <?= count(array_filter($users, function($u) { return $u['role'] === 'member'; })) ?>
                                            </div>
                                            <small class="text-muted">Member</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Forms for Actions -->
<form id="deleteForm" method="POST" style="display: none;">
    <input type="hidden" name="action" value="delete">
</form>

<form id="resetPasswordForm" method="POST" style="display: none;">
    <input type="hidden" name="action" value="reset_password">
</form>

<script>
function deleteUser(userId, username) {
    if (confirm(`Apakah Anda yakin ingin menghapus user "${username}"?\n\nTindakan ini tidak dapat dibatalkan!`)) {
        const form = document.getElementById('deleteForm');
        form.action = '<?= base_url('users/delete/') ?>' + userId;
        form.submit();
    }
}

function resetPassword(userId, username) {
    if (confirm(`Apakah Anda yakin ingin mereset password user "${username}"?\n\nPassword akan direset ke default berdasarkan role.`)) {
        const form = document.getElementById('resetPasswordForm');
        form.action = '<?= base_url('users/reset-password/') ?>' + userId;
        form.submit();
    }
}
</script>

<style>
.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.075);
}

.btn-group .btn {
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.badge {
    font-size: 0.75em;
}

.card.bg-light {
    border: 1px solid #dee2e6;
}
</style>
<?= $this->endSection() ?>