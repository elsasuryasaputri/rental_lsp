<?php
$rentals = [
    ["Fortuner", 1000000, "fortuner.jpg"],
    ["Creta", 900000, "creta.jpg"],
    ["CRV", 700000, "crv.jpg"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rental Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-primary-subtle">
        <div class="container">
            <a class="navbar-brand" href="#">Rental Kami</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero text-center py-5 bg-light">
        <div class="container">
            <h1 class="fw-bold">Selamat Datang di RentalKami</h1>
            <p class="text-muted">Pelayanan Terbaik untuk Setiap Tujuan</p>
            <a href="#produk" class="btn btn-secondary mt-3">Lihat Mobil</a>
        </div>
    </section>  

    <!-- Produk Section -->
    <div class="container mt-5">
        <section id="produk">
            <h2 class="text-center">Jenis Mobil</h2>
            <div class="row">
                <?php foreach ($rentals as $indexarray => $nilai) { ?>
                    <div class="col-md-4">
                        <div class="product-card">
                            <img src="img/<?= $nilai[2] ?>" alt="<?= $nilai[0] ?>">
                            <h5 class="mt-2"><?= $nilai[0] ?></h5>
                            <h5 class="mt-2">Rp <?= number_format($nilai[1], 0, ',', '.') ?></h5>
                            <a href="pesan.php?indexarray=<?= $indexarray ?>" class="btn btn-secondary mt-2">Pesan</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
    </div>

    <!-- Tentang Kami -->
    <div class="container mt-5">
        <section id="tentang">
            <div class="card shadow-lg">
                <div class="card-body text-center">
                    <h2 class="card-title">Tentang Kami</h2>
                    <p class="card-text">Selamat datang di <strong>Rental Kami</strong>...</p>
                    <p class="card-text">Kami berlokasi di <strong>Jalan M.T Haryono, RT.5 RW.01</strong>...</p>
                    <p class="card-text">Kami selalu mengutamakan kepuasan pelanggan...</p>
                    <hr>
                    <h5>Hubungi Kami</h5>
                    <p><strong>📍 Alamat:</strong> </p>
                    <p><strong>📞 Telepon:</strong> <a href="tel:[+62895383875089]">+62895383875089</a></p>
                    <p><strong>📧 Email:</strong> <a href="mailto:[rentalkami@gmail.com]">rentalkami@gmail.com</a></p>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="bg-dark-subtle text-white text-center py-2 mt-5">
        <p>&copy; 2026 Rental.</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
