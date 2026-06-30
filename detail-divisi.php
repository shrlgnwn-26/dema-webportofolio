<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
        // Mengambil nama divisi dari URL, jika tidak ada default-nya ke 'Organisasi'
        $divisi = isset($_GET['nama']) ? $_GET['nama'] : 'Organisasi';
        // Membuat huruf pertama menjadi kapital untuk Judul Tab (ex: kominfo -> Kominfo)
        $judul_divisi = ucfirst($divisi); 
    ?>
    <title>Divisi <?= $judul_divisi; ?> - DEMA UPS Bekasi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .galeri-foto img {
            width: 100%;
            height: 250px;
            object-fit: cover; /* Agar foto tidak gepeng */
            border-radius: 10px;
            transition: transform 0.3s ease;
        }
        .galeri-foto img:hover {
            transform: scale(1.03); /* Efek zoom sedikit saat kursor di atas foto */
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </nav>

    <?php if ($divisi == 'kominfo'): ?>
        
        <header class="bg-white py-5 border-bottom">
            <div class="container text-center">
                <div class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3 fw-bold">DIVISI DEMA</div>
                <h1 class="display-5 fw-bold text-dark">Komunikasi dan Informasi (KOMINFO)</h1>
                <p class="lead text-muted col-lg-8 mx-auto">
                    Suara dan wajah DEMA UPS Bekasi. Berfokus pada pengelolaan media komunikasi visual, penyebaran berita kampus, serta penyalur aspirasi mahasiswa melalui platform digital.
                </p>
            </div>
        </header>

        <main class="container my-5">
            <div class="row mb-5">
                <div class="col-md-6 mb-4">
                    <div class="card h-100 p-4 shadow-sm border-0">
                        <h4 class="fw-bold text-primary mb-3"><i class="fa-solid fa-tasks me-2"></i>Tugas Pokok & Fungsi</h4>
                        <ul class="text-muted shared-list">
                            <li class="mb-2">Mengelola seluruh akun media sosial resmi DEMA UPS Bekasi.</li>
                            <li class="mb-2">Mendokumentasikan setiap kegiatan/program kerja organisasi.</li>
                            <li class="mb-2">Membuat desain publikasi, pamflet, dan rilis pers resmi.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 p-4 shadow-sm border-0">
                        <h4 class="fw-bold text-primary mb-3"><i class="fa-solid fa-bullseye me-2"></i>Fokus Program</h4>
                        <p class="text-muted">
                            Saat ini Kominfo berfokus pada pengembangan konten kreatif melalui program <strong>DEMA UPS TV</strong> di YouTube serta peningkatan interaksi aspirasi di Instagram.
                        </p>
                    </div>
                </div>
            </div>

            <section class="mb-5">
                <h3 class="fw-bold text-dark mb-4 text-center"><i class="fa-solid fa-images text-primary me-2"></i>Dokumentasi & Struktur Anggota</h3>
                
                <div class="row g-4 galeri-foto">
                    <div class="col-md-4 col-sm-6">
                        <div class="card border-0 shadow-sm overflow-hidden">
                            <img src="img/kominfo-ketua.jpg" alt="Ketua Kominfo" onerror="this.src='https://placehold.co/400x300?text=Foto+Ketua+Divisi'">
                            <div class="card-body text-center">
                                <h5 class="fw-bold mb-0">Nama Ketua</h5>
                                <small class="text-primary fw-medium">Ketua Divisi Kominfo</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="card border-0 shadow-sm overflow-hidden">
                            <img src="img/kominfo-kegiatan1.jpg" alt="Kegiatan Kominfo" onerror="this.src='https://placehold.co/400x300?text=Foto+Kegiatan+1'">
                            <div class="card-body text-center">
                                <h5 class="fw-bold mb-0">Liputan Seminar</h5>
                                <small class="text-muted">Dokumentasi Proker</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="card border-0 shadow-sm overflow-hidden">
                            <img src="img/kominfo-kegiatan2.jpg" alt="Anggota Kominfo" onerror="this.src='https://placehold.co/400x300?text=Foto+Kegiatan+2'">
                            <div class="card-body text-center">
                                <h5 class="fw-bold mb-0">Produksi Konten</h5>
                                <small class="text-muted">DEMA TV Behind The Scene</small>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

    <?php else: ?>
        <div class="container text-center my-5 py-5">
            <h2 class="fw-bold text-muted">Halaman Divisi <?= $judul_divisi; ?> Sedang Dipersiapkan.</h2>
            <a href="index.php" class="btn btn-primary mt-3">Kembali</a>
        </div>
    <?php endif; ?>

    <footer class="text-center py-4 bg-dark text-white-50">
        <p class="mb-0">&copy; 2026 DEMA Universitas Panca Sakti</p>
    </footer>

</body>
</html>