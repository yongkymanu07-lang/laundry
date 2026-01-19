<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>YOUNGKYLAUNDRY</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="assets/icon.png"> 
    <!-- Bootstrap 4 CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d6efd, #6c757d);
        }
        .card {
            border-radius: 12px;
            height: 100%;
        }
        .brand-title {
            font-size: 32px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="row w-100">

        <!-- KOLOM KIRI : INFORMASI WEBSITE -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-lg">
                <div class="card-body p-5">
                    <h1 class="brand-title mb-3">YOUNGKYLAUNDRY</h1>
                    <p class="text-muted text-justify">
                    YOUNGKYLAUNDRY merupakan usaha jasa pencucian pakaian yang
                        mengutamakan kualitas layanan, ketepatan waktu, dan
                        kepuasan pelanggan. Sistem ini dirancang untuk membantu
                        pengelolaan data pelanggan dan transaksi laundry secara
                        terkomputerisasi dan efisien.
                    </p>

                    <hr>

                    <ul class="text-muted">
                        <li>Layanan cepat dan profesional</li>
                        <li>Sistem informasi terintegrasi</li>
                        <li>Akses data yang akurat dan real-time</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN : MENU LOGIN -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-lg">
                <div class="card-body p-5 text-center">
                    <h3 class="font-weight-bold mb-4">Menu Login</h3>

                    <a href="petugas/auth/login.php" class="btn btn-primary btn-lg btn-block mb-3">
                        Login Admin
                    </a>

                    <a href="pelanggan/auth/loginpelanggan.php" class="btn btn-outline-primary btn-lg btn-block">
                        Login User
                    </a>
                </div>

                <div class="card-footer text-center text-muted small">
                    © <?= date('Y'); ?> YOUNGKYLAUNDRY
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Bootstrap 4 JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
