<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Edit Buku</h4>
                    <a href="<?= base_url('books') ?>" class="btn btn-secondary">Kembali</a>
                </div>
                <div class="card-body">
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('books/edit/' . $book['id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?= (validation_show_error('title')) ? 'is-invalid' : '' ?>" 
                                           id="title" name="title" value="<?= old('title', $book['title']) ?>" required>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('title') ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="author" class="form-label">Penulis <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?= (validation_show_error('author')) ? 'is-invalid' : '' ?>" 
                                           id="author" name="author" value="<?= old('author', $book['author']) ?>" required>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('author') ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="isbn" class="form-label">ISBN <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?= (validation_show_error('isbn')) ? 'is-invalid' : '' ?>" 
                                           id="isbn" name="isbn" value="<?= old('isbn', $book['isbn']) ?>" required>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('isbn') ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?= (validation_show_error('category')) ? 'is-invalid' : '' ?>" 
                                           id="category" name="category" value="<?= old('category', $book['category']) ?>" 
                                           placeholder="Contoh: Fiksi, Non-Fiksi, Teknologi, dll." required>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('category') ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control <?= (validation_show_error('stock')) ? 'is-invalid' : '' ?>" 
                                           id="stock" name="stock" value="<?= old('stock', $book['stock']) ?>" min="0" required>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('stock') ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control <?= (validation_show_error('description')) ? 'is-invalid' : '' ?>" 
                                      id="description" name="description" rows="4"><?= old('description', $book['description'] ?? '') ?></textarea>
                            <div class="invalid-feedback">
                                <?= validation_show_error('description') ?>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="<?= base_url('books') ?>" class="btn btn-outline-secondary me-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>