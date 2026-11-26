<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<!-- Banner selamat datang -->
<div class="card bg-primary text-white border-0 mb-4">
    <div class="card-body p-4">
        <h3 class="mb-1">Selamat datang di Toko Naeiy</h3>
        <p class="mb-3">Ringkasan data toko hari ini.</p>
        <a href="/transaksi/create" class="btn btn-light btn-sm me-1">
            <i class="bi bi-cart-plus me-1"></i>Transaksi Baru
        </a>
        <a href="/produk/create" class="btn btn-outline-light btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
        </a>
    </div>
</div>

<div class="row">
    <!-- Total produk -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 56px; height: 56px;">
                    <i class="bi bi-box-seam fs-3"></i>
                </div>
                <div>
                    <small class="text-muted">Total Item Produk</small>
                    <h3 class="mb-0"><?= $total_produk; ?></h3>
                    <a href="/produk" class="small text-decoration-none">Lihat detail</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Total stok -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 56px; height: 56px;">
                    <i class="bi bi-boxes fs-3"></i>
                </div>
                <div>
                    <small class="text-muted">Total Stok Barang</small>
                    <h3 class="mb-0"><?= $total_stok; ?></h3>
                    <a href="/laporan" class="small text-decoration-none">Lihat laporan</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Estimasi aset -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 56px; height: 56px;">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
                <div>
                    <small class="text-muted">Estimasi Nilai Aset</small>
                    <h3 class="mb-0">Rp <?= number_format($total_aset, 0, ',', '.'); ?></h3>
                    <small class="text-muted">Harga x stok seluruh barang</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
