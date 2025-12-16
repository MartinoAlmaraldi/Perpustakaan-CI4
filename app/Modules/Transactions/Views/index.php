<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Transaksi Perpustakaan</h4>
                    <div>
                        <a href="<?= base_url('transactions/borrow') ?>" class="btn btn-primary">Pinjam Buku</a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="search" placeholder="Cari buku, penulis, atau peminjam..." value="<?= $search ?>">
                            </div>
                            <div class="col-md-3">
                                <select class="form-control" name="status">
                                    <option value="">Semua Status</option>
                                    <option value="borrowed" <?= $status === 'borrowed' ? 'selected' : '' ?>>Dipinjam</option>
                                    <option value="returned" <?= $status === 'returned' ? 'selected' : '' ?>>Dikembalikan</option>
                                    <option value="overdue" <?= $status === 'overdue' ? 'selected' : '' ?>>Terlambat</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                            </div>
                            <div class="col-md-2">
                                <a href="<?= base_url('transactions') ?>" class="btn btn-outline-secondary">Reset</a>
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
                                    <th>Peminjam</th>
                                    <th>Buku</th>
                                    <th>Penulis</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Tgl Kembali</th>
                                    <th>Tgl Dikembalikan</th>
                                    <th>Status</th>
                                    <th>Denda</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $transaction): ?>
                                <tr>
                                    <td><?= $transaction['id'] ?></td>
                                    <td><?= $transaction['username'] ?></td>
                                    <td><?= $transaction['title'] ?></td>
                                    <td><?= $transaction['author'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($transaction['borrow_date'])) ?></td>
                                    <td><?= date('d/m/Y', strtotime($transaction['due_date'])) ?></td>
                                    <td><?= $transaction['return_date'] ? date('d/m/Y', strtotime($transaction['return_date'])) : '-' ?></td>
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'borrowed' => 'warning',
                                            'returned' => 'success',
                                            'overdue' => 'danger'
                                        ];
                                        $statusText = [
                                            'borrowed' => 'Dipinjam',
                                            'returned' => 'Dikembalikan',
                                            'overdue' => 'Terlambat'
                                        ];
                                        ?>
                                        <span class="badge bg-<?= $statusClass[$transaction['status']] ?>">
                                            <?= $statusText[$transaction['status']] ?>
                                        </span>
                                    </td>
                                    <td>Rp <?= number_format($transaction['fine_amount']) ?></td>
                                    <td>
                                        <?php if ($transaction['status'] === 'borrowed'): ?>
                                            <a href="<?= base_url('transactions/return/' . $transaction['id']) ?>" class="btn btn-sm btn-success">Kembalikan</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>