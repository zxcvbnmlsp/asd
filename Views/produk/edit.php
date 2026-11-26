<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-8">

        <!-- Form ubah produk -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning">
                <i class="bi bi-pencil-square me-2"></i>Form Ubah Data Produk
            </div>

            <form action="/produk/update/<?= $produk['id_produk']; ?>" method="post">
                <?= csrf_field(); ?>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="kode_produk" class="form-label">Kode Produk</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-upc"></i></span>
                                <input type="text" class="form-control" id="kode_produk" name="kode_produk"
                                    value="<?= $produk['kode_produk']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                <input type="text" class="form-control" id="nama_produk" name="nama_produk"
                                    value="<?= $produk['nama_produk']; ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="harga" name="harga"
                                    value="<?= $produk['harga']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-boxes"></i></span>
                                <input type="number" class="form-control" id="stok" name="stok"
                                    value="<?= $produk['stok']; ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white text-end">
                    <a href="/produk" class="btn btn-light border">Kembali</a>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-check-lg me-1"></i>Ubah Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
