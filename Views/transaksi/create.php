<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<!-- Pesan error -->
<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= session()->getFlashdata('error'); ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-7">

        <!-- Form transaksi -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white">
                <i class="bi bi-cart-check me-2"></i>Kasir - Transaksi Baru
            </div>

            <form action="/transaksi/save" method="post">
                <?= csrf_field(); ?>

                <div class="card-body">
                    <div class="mb-3">
                        <label for="id_produk" class="form-label">Pilih Produk</label>

                        <select class="form-select" id="id_produk" name="id_produk" required>
                            <option value="">-- Pilih Produk --</option>

                            <?php foreach ($produk as $p) : ?>
                                <option value="<?= $p['id_produk']; ?>">
                                    <?= $p['nama_produk']; ?>
                                    (Stok: <?= $p['stok']; ?> | Harga: Rp <?= number_format($p['harga'], 0, ',', '.'); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah Beli</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-123"></i></span>
                            <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" required>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white text-end">
                    <a href="/transaksi" class="btn btn-light border">Kembali</a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-wallet2 me-1"></i>Proses Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
