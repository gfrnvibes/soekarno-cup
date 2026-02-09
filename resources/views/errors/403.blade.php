<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Dilarang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fffaf0;
            /* Memastikan body memenuhi layar tanpa scroll jika konten sedikit */
            min-height: 100vh; 
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        
        .error-card {
            max-width: 600px;
            width: 100%;
        }

        .illustration-img {
            /* Membatasi tinggi gambar agar tidak memakan seluruh layar */
            max-height: 250px;
            width: auto;
            object-fit: contain;
        }

        .error-code {
            font-size: clamp(3rem, 10vw, 5rem); /* Ukuran font adaptif */
            font-weight: 800;
            color: #dc3545;
            line-height: 1;
        }

        @media (max-width: 576px) {
            .illustration-img {
                max-height: 180px;
            }
        }
    </style>
</head>
<body>

<div class="error-card text-center">
    <img src="https://illustrations.popsy.co/gray/falling.svg" 
         alt="403 Forbidden Illustration" 
         class="illustration-img img-fluid mb-4">
    
    <h1 class="error-code mb-2">403</h1>
    <h2 class="fw-bold h4 mb-3">Eits! Area Terbatas.</h2>
    <p class="text-muted mb-4 px-3">
        Maaf, kamu tidak memiliki izin untuk melihat halaman ini. <br class="d-none d-md-block">
        Pastikan kamu sudah login dengan akun yang tepat atau hubungi admin.
    </p>
    
    <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
        <a href="javascript:history.back()" class="btn btn-outline-dark px-4 py-2 shadow-sm">
            Kembali
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>