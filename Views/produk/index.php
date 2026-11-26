<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<!-- Judul dan tombol tambah -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Daftar Produk</h4>
        <small class="text-muted">Kelola data barang yang dijual.</small>
    </div>
    <a href="/produk/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Produk
    </a>
</div>

<!-- Pesan sukses -->
<?php if (session()->getFlashdata('pesan')) : ?>
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= session()->getFlashdata('pesan'); ?>
    </div>
<?php endif; ?>

<!-- Tabel produk -->
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">No</th>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $i = 1; ?>

                <?php foreach ($produk as $p) : ?>
                    <tr>
                        <td class="ps-3"><?= $i++; ?></td>
                        <td><span class="badge text-bg-light border"><?= $p['kode_produk']; ?></span></td>
                        <td class="fw-semibold"><?= $p['nama_produk']; ?></td>
                        <td class="text-end">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <!-- stok 5 ke bawah ditandai merah -->
                            <span class="badge rounded-pill text-bg-<?= $p['stok'] > 5 ? 'success' : 'danger' ?>">
                                <?= $p['stok']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="/produk/edit/<?= $p['id_produk']; ?>" class="btn btn-outline-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>

                            <!-- Form hapus -->
                            <form
                                action="/produk/<?= $p['id_produk']; ?>"
                                method="post"
                                class="d-inline"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');"
                            >
                                <?= csrf_field(); ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($produk)) : ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
