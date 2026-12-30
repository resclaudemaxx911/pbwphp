<?php
// Data artikel gunung
$gunung = [
    [
        "nama" => "Gunung Prau",
        "gambar" => "prauu.jpg",
        "deskripsi" => "Gunung Prau adalah destinasi wisata dan pendakian populer di Dataran Tinggi Dieng, Jawa Tengah, dengan ketinggian sekitar 2.565 hingga 2.590 meter di atas permukaan laut (mdpl)."
    ],
    [
        "nama" => "Gunung Pakuwaja",
        "gambar" => "pakuwaja.jpeg",
        "deskripsi" => "Gunung Pakuwaja memiliki ketinggian 2.421 meter di atas permukaan laut (mdpl) dan terletak di kawasan Dataran Tinggi Dieng, Wonosobo, Jawa Tengah."
    ],
    [
        "nama" => "Gunung Sindoro",
        "gambar" => "sindoro.jpeg",
        "deskripsi" => "Gunung Sindoro (3.136 mdpl) merupakan gunung populer dengan pemandangan kawah dan panorama alam yang luas."
    ],
    [
        "nama" => "Gunung Bismo",
        "gambar" => "bismo.jpg",
        "deskripsi" => "Gunung Bismo atau Gunung Bisma adalah gunung dengan ketinggian 2.365 meter di atas permukaan laut (mdpl), terletak di Kabupaten Wonosobo."
    ],
    [
        "nama" => "Gunung Kembang",
        "gambar" => "kembang.jpg",
        "deskripsi" => "Gunung Kembang adalah gunung yang terletak di Kabupaten Wonosobo, Jawa Tengah, dengan ketinggian sekitar 2.340 mdpl."
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap - Gunung Indonesia</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html { scroll-behavior: smooth; }
        body {
            background-color: white;
            color: #212529;
            transition: 0.3s;
        }
        /* Warna biru untuk bagian About Me */
        #about-me {
            background-color: #0d6efd;
            color: white;
            transition: 0.3s;
        }

        /* Card About Me tetap berwarna putih */
        #about-me .card {
            background-color: #ffffff;
            color: #212529;
        }
        #hero, #gallery {
            background-color: #0d6efd;
            color: white;
            transition: 0.3s;
        }
        #gallery .carousel img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        footer {
            padding: 25px;
            background-color: #f8f9fa;
        }
        footer a { text-decoration: none; }
        body.dark-mode {
            background-color: #212529;
            color: white;
        }
        body.dark-mode #article {
            background-color: #212529;
            color: white;
        }
        body.dark-mode .card {
            background-color: #343a40;
            color: white;
        }
        body.dark-mode .card-footer {
            background-color: #495057;
            color: white;
        }
        body.dark-mode footer {
            background-color: #343a40;
            color: white;
        }
        body.dark-mode footer a,
        body.dark-mode .navbar-brand,
        body.dark-mode .nav-link {
            color: white !important;
        }
        body.dark-mode .navbar {
            background-color: #343a40 !important;
        }
        body.dark-mode #hero,
        body.dark-mode #gallery {
            background-color: #343a40;
            color: white;
        }
        body.dark-mode #about-me {
        background-color: #636d78ff;
        color: white;
        }

        body.dark-mode #about-me .card {
            background-color: #797c7fff;
            color: white;
        }
        #scrollTop {
            position: fixed;
            bottom: 25px;
            right: 25px;
            display: none;
            z-index: 999;
            border-radius: 50%;
            width: 45px;
            height: 45px;
        }
        #tanggalJam {
            font-size: 14px;
            font-weight: bold;
        }
       
    </style>
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#hero">Lingkup Gunung Dieng</a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about-me">About Me</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#article">Article</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#gallery">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#schedule">Schedule</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.php" target="_blank">Login</a>
                </li>
            </ul>
                <div class="d-flex gap-2">
                    <button id="darkButton" class="btn btn-dark">
                        <i class="bi bi-moon-stars-fill"></i> Dark
                    </button>
                    <button id="lightButton" class="btn btn-outline-secondary">
                        <i class="bi bi-sun-fill"></i> Light
                    </button>
                </div>
            </div>
        </div>
    </nav>
     <!-- nav begin -->
    
    <!-- nav end -->
    <style>
    #about-me {
        scroll-margin-top: 70px; /* agar judul tidak tertutup navbar */
    }
    #about-me .about-card {
        max-width: 1100px;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
    }
    #about-me .foto {
        width: 220px;
        height: 220px;
        object-fit: contain;
        background: #fff;
    }
    #about-me .about-text {
        line-height: 1.7;
    }
</style>

<section id="about-me" class="text-center p-5">
    <div class="container">
        <h1 class="fw-bold display-4 pb-3">about me</h1>

        <div class="card about-card mx-auto p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row align-items-center gap-4 gap-md-5">
                <img src="img/fares.jpeg"
                     class="foto rounded-circle flex-shrink-0"
                     alt="Logo Universitas Dian Nuswantoro">

                <div class="text-center text-md-start">
                    <h3 class="fw-bold">Almer Fahres Alzhibland</h3>
                    <p class="text-body-secondary mb-3">Mahasiswa Fakultas Teknologi Cerdas - Universitas Dian Nuswantoro</p>

                    <p class="about-text mb-0">
                        Halo! Saya adalah seorang mahasiswa yang sedang menempuh pendidikan di Universitas Dian Nuswantoro. Website My Daily Journal ini dibuat sebagai bagian dari penugasan Ujian Tengah Semester (UTS) mata kuliah Pemrograman Web menggunakan Bootstrap. Saya memiliki beberapa hobi, yaitu bermain basket, mendaki gunung, bermain bulu tangkis, dan mendengarkan musik. Bermain basket dan bulu tangkis menjadi cara saya menjaga kebugaran sekaligus melatih kerja sama dan sportivitas. Sementara itu, mendaki gunung memberi kesempatan untuk menikmati keindahan alam, mencari pengalaman baru, dan melepas penat. Mendengarkan musik menemani waktu luang dan meningkatkan suasana hati. Melalui website ini, saya ingin membagikan cerita, pengalaman, dan kegiatan sehari-hari saya, serta berbagi hal-hal menarik kepada orang lain.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
    <section id="schedule" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">schedule</h1>
            <div class="row row-cols-2 row-cols-sm-3 g-4 justify-content-center">
                <div class="col col-sm-4">
                    <div class="card h-100">
                        <div class="card-header fw-bold">SENIN</div>
                        <div class="card-body">
                            <h5 class="card-title">07:00 - 08:40</h5>
                            <p class="card-text">Rekayasa Perangkat Lunak<br>H.3.11</p>
                            <h5 class="card-title">12:30 - 15:00</h5>
                            <p class="card-text">Sistem Operasi<br>H.3.3</p>
                            <h5 class="card-title">18:30 - 20:00</h5>
                            <p class="card-text">Pendidikan Kewarganegaraan<br>Kulino</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Dosen: Pengampu</small>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-4">
                    <div class="card h-100">
                        <div class="card-header fw-bold">SELASA</div>
                        <div class="card-body">
                            <h5 class="card-title">07:00 - 08:40</h5>
                            <p class="card-text">Etika Profesi<br>H.4.7</p>
                            <h5 class="card-title">14:10 - 15:50</h5>
                            <p class="card-text">Pemrograman Web<br>D.2.K</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Dosen: Pengampu</small>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-4">
                    <div class="card h-100">
                        <div class="card-header fw-bold">RABU</div>
                        <div class="card-body">
                            <h5 class="card-title">07:00 - 08:40</h5>
                            <p class="card-text">Technopreneurship<br>H.5.7</p>
                            <h5 class="card-title">09:30 - 12:00</h5>
                            <p class="card-text">Probalitas<br>H.3.1</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Dosen: Pengampu</small>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-8">
                    <div class="card h-100">
                        <div class="card-header fw-bold">KAMIS</div>
                        <div class="card-body">
                            <h5 class="card-title">07:10 - 09:00</h5>
                            <p class="card-text">Logif<br>H.3.11</p>
                            <h5 class="card-title">14:10 - 15:50</h5>
                            <p class="card-text">Basis Data<br>H.5.5</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Dosen: Asisten Praktikum</small>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-4">
                    <div class="card h-100">
                        <div class="card-header fw-bold">JUMAT</div>
                        <div class="card-body">
                        
                            <h5 class="card-title">14:10 - 15:50</h5>
                            <p class="card-text">Basis Data<br>D.3.M</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Dosen: Pengampu</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
 <!-- HERO -->
    <section id="hero" class="text-center text-sm-start p-5">
        <div class="container">
            <div class="d-sm-flex flex-sm-row-reverse align-items-center gap-4">
                <img src="img/prauu.jpg" class="img-fluid" width="300" alt="Gunung Prau">
                <div>
                    <h1 class="fw-bold display-4">Gunung yang Mengelilingi Keindahan Wisata Dieng</h1>
                    <p class="lead fs-4">5 Gunung di Sekitar Wisata Dieng, Bisa Sekalian Mendaki</p>
                    <p id="tanggalJam" class="mt-3"></p>
                </div>
            </div>
        </div>
    </section>

    <!-- ARTICLE -->
    <section id="article" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Article</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php foreach ($gunung as $item): ?>
                    <div class="col">
                        <div class="card h-100">
                            <img src="img/<?= htmlspecialchars($item['gambar']); ?>"
                                 class="card-img-top"
                                 alt="<?= htmlspecialchars($item['nama']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($item['nama']); ?></h5>
                                <p class="card-text"><?= htmlspecialchars($item['deskripsi']); ?></p>
                            </div>
                            <div class="card-footer">
                                <small>Gunung di Dieng</small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- GALLERY -->
    <section id="gallery" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Gallery</h1>
            <div id="carouselExample" class="carousel slide">
                <div class="carousel-inner">
                    <?php foreach ($gunung as $index => $item): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : ''; ?>">
                            <img src="img/<?= htmlspecialchars($item['gambar']); ?>"
                                 class="d-block w-100"
                                 alt="<?= htmlspecialchars($item['nama']); ?>">
                        </div>
                    <?php endforeach; ?>
                </div>

                <button class="carousel-control-prev" type="button"
                    data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>

                <button class="carousel-control-next" type="button"
                    data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>
     <!-- FOOTER -->
    <footer class="text-center">
        <div>
            <a href="https://www.instagram.com/almerfahres_/" aria-label="Instagram">
                <i class="bi bi-instagram h2 p-2 text-dark"></i>
            </a>
            <a href="https://twitter.com/udinusofficial" aria-label="Twitter">
                <i class="bi bi-twitter h2 p-2 text-dark"></i>
            </a>
            <a href="https://wa.me/629090990" aria-label="WhatsApp">
                <i class="bi bi-whatsapp h2 p-2 text-dark"></i>
            </a>
        </div>
        <p class="mb-0">&copy; <?= date("Y"); ?> Website Gunung Indonesia</p>
    </footer>

    <!-- SCROLL TO TOP -->
    <button id="scrollTop" class="btn btn-primary" title="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Menampilkan tanggal dan jam
        function tampilkanWaktu() {
            const waktu = new Date();
            const tanggal = waktu.toLocaleDateString("id-ID", {
                weekday: "long",
                day: "numeric",
                month: "long",
                year: "numeric"
            });
            const jam = waktu.toLocaleTimeString("id-ID");
            document.getElementById("tanggalJam").innerHTML = tanggal + " | " + jam;
        }

        tampilkanWaktu();
        setInterval(tampilkanWaktu, 1000);

        // Dark mode dan light mode
        const darkButton = document.getElementById("darkButton");
        const lightButton = document.getElementById("lightButton");

        function darkMode() {
            document.body.classList.add("dark-mode");
            darkButton.classList.replace("btn-dark", "btn-secondary");
            lightButton.classList.replace("btn-outline-secondary", "btn-light");
        }

        function lightMode() {
            document.body.classList.remove("dark-mode");
            darkButton.classList.replace("btn-secondary", "btn-dark");
            lightButton.classList.replace("btn-light", "btn-outline-secondary");
        }

        darkButton.addEventListener("click", darkMode);
        lightButton.addEventListener("click", lightMode);

        // Tombol kembali ke atas
        const tombolAtas = document.getElementById("scrollTop");

        window.addEventListener("scroll", function () {
            tombolAtas.style.display = window.scrollY > 200 ? "block" : "none";
        });

        tombolAtas.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    </script>
</body>
</html>