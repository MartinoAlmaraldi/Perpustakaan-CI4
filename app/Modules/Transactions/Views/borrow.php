<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Peminjaman Buku</h4>
                </div>
                <div class="card-body">
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="<?= base_url('transactions/borrow') ?>">
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Peminjam</label>
                            <select class="form-control" id="user_id" name="user_id" required>
                                <option value="">Pilih Peminjam</option>
                                <?php foreach ($users as $user): ?>
                                <option value="<?= $user['id'] ?>"><?= $user['username'] ?> - <?= $user['email'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="book_id" class="form-label">Buku</label>
                            <select class="form-control" id="book_id" name="book_id" required>
                                <option value="">Pilih Buku</option>
                                <?php foreach ($books as $book): ?>
                                <option value="<?= $book['id'] ?>">
                                    <?= $book['title'] ?> - <?= $book['author'] ?> (Stok: <?= $book['stock'] ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="due_date" class="form-label">Tanggal Kembali</label>
                            <input type="date" class="form-control" id="due_date" name="due_date" 
                                   min="<?= date('Y-m-d', strtotime('+1 day')) ?>" 
                                   value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan (Opsional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= base_url('transactions') ?>" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Pinjam Buku</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>