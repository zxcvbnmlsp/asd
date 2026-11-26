<?php $seg = service('request')->getUri()->getSegment(1); // menu yang sedang aktif ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title ?? 'Sistem Informasi Toko' ?></title>

    <!-- Bootstrap CSS dan Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="row g-0 min-vh-100">

        <!-- Sidebar -->
        <aside class="col-md-3 col-lg-2 bg-white border-end p-3">
            <a href="/" class="d-flex align-items-center text-decoration-none text-dark mb-4">
                <i class="bi bi-shop fs-3 text-primary me-2"></i>
                <span class="fs-5 fw-bold">Toko Naeiy</span>
            </a>

            <ul class="nav nav-pills flex-column gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= $seg == '' ? 'active' : 'text-dark' ?>" href="/">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg == 'produk' ? 'active' : 'text-dark' ?>" href="/produk">
                        <i class="bi bi-box-seam me-2"></i>Kelola Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg == 'transaksi' ? 'active' : 'text-dark' ?>" href="/transaksi">
                        <i class="bi bi-cart-check me-2"></i>Kasir / Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $seg == 'laporan' ? 'active' : 'text-dark' ?>" href="/laporan">
                        <i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Area kanan -->
        <main class="col-md-9 col-lg-10">

            <!-- Bar atas -->
            <div class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><?= $title ?? 'Sistem Informasi Toko' ?></span>
                <small class="text-muted"><?= date('d M Y') ?></small>
            </div>

            <!-- Konten utama -->
            <div class="p-4">
                <?= $this->renderSection('content') ?>
            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
