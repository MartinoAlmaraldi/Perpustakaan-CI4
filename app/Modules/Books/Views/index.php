<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Daftar Buku</h4>
                    <?php if ($isAdmin): ?>
                        <a href="<?= base_url('books/create') ?>" class="btn btn-primary">Tambah Buku</a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <!-- Search & Filter Form -->
                    <form method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Cari judul, penulis, atau ISBN..." value="<?= $search ?>">
                            </div>
                            <div class="col-md-3">
                                <select class="form-control" name="category">
                                    <option value="">Semua Kategori</option>
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat ?>" <?= $category === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                            </div>
                            <div class="col-md-2">
                                <a href="<?= base_url('books') ?>" class="btn btn-outline-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>ISBN</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <?php if ($isAdmin): ?>
                                        <th>Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($books as $book): ?>
                                <tr>
                                    <td><?= $book['id'] ?></td>
                                    <td><?= $book['title'] ?></td>
                                    <td><?= $book['author'] ?></td>
                                    <td><?= $book['isbn'] ?></td>
                                    <td><?= $book['category'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $book['stock'] > 0 ? 'success' : 'danger' ?>">
                                            <?= $book['stock'] ?>
                                        </span>
                                    </td>
                                    <?php if ($isAdmin): ?>
                                        <td>
                                            <a href="<?= base_url('books/edit/' . $book['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="<?= base_url('books/delete/' . $book['id']) ?>" class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!$isAdmin): ?>
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle"></i> Anda dapat melihat daftar buku, silahkan hubungi admin jika ingin menambah daftar buku.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>