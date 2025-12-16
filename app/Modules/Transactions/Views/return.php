<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Pengembalian Buku</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <strong>Peminjam:</strong> <?= $transaction['username'] ?><br>
                            <strong>Buku:</strong> <?= $transaction['title'] ?><br>
                            <strong>Penulis:</strong> <?= $transaction['author'] ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Tanggal Pinjam:</strong> <?= date('d/m/Y', strtotime($transaction['borrow_date'])) ?><br>
                            <strong>Tanggal Kembali:</strong> <?= date('d/m/Y', strtotime($transaction['due_date'])) ?><br>
                            <?php 
                            $today = date('Y-m-d');
                            $dueDate = $transaction['due_date'];
                            if ($today > $dueDate): 
                                $lateDays = (strtotime($today) - strtotime($dueDate)) / (60 * 60 * 24);
                                $fine = $lateDays * 1000;
                            ?>
                            <div class="alert alert-warning mt-2">
                                <strong>Terlambat <?= $lateDays ?> hari!</strong><br>
                                Denda: Rp <?= number_format($fine) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <form method="POST" action="<?= base_url('transactions/return/' . $transaction['id']) ?>">
                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan Pengembalian</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" 
                                      placeholder="Kondisi buku, kerusakan, dll."></textarea>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= base_url('transactions') ?>" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-success">Kembalikan Buku</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>