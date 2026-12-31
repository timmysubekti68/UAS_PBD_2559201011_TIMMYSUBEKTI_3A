<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BORDIR KREATIF TIMMY SUBEKTI</title>
    <link rel="stylesheet" href="style.css?v=2">

    <style>
        /* ========================================
           ABOUT SECTION - PERAPIHAN
        ======================================== */

        #about {
            text-align: center;
        }

        #about h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        #about .about-content {
            width: 100%;
            max-width: 650px;
            margin: 0 auto;
            text-align: center;
        }

        #about .about-content p {
            text-align: center;
            line-height: 1.8;
            margin-bottom: 18px;
        }

        #about .about-content p:last-child {
            margin-bottom: 0;
        }

        /* ========================================
           GALLERY SECTION - PERAPIHAN GARIS & TINGGI FOTO
        ======================================== */
        .gallery-card figure {
            display: flex;
            flex-direction: column;
            height: 100%;
            margin: 0;
        }

        .gallery-card img {
            width: 100% !important;
            height: 220px !important;
            object-fit: cover !important;
            display: block;
        }

        .gallery-card figcaption {
            margin-top: auto;
        }

        @media screen and (max-width: 768px) {
            #about .about-content {
                width: 100%;
                padding: 0 10px;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header>
        <h1>BORDIR KREATIF TIMMY SUBEKTI</h1>

        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="pelanggan.php">Data Pelanggan</a></li>
                <li><a href="kategori.php">Data Kategori</a></li>
                <li><a href="layanan.php">Data Layanan</a></li>
                <li><a href="pesanan.php">Data Pesanan</a></li>
                <li><a href="detailpesanan.php">Data Detail Pesanan</a></li>
                <li><a href="pembayaran.php">Data Pembayaran</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <!-- Home -->
        <section id="home">
            <div class="home-center">
                <h2>WELCOME TO BORDIR KREATIF TIMMY SUBEKTI</h2>

                <p>
                    Temukan berbagai informasi seputar jasa bordir custom
                    di Bordir Kreatif Timmy Subekti. Kami hadir untuk membantu
                    mewujudkan desain bordir identitas, seragam, hingga produk kreatif
                    dengan hasil rapi dan berkualitas.
                </p>

                <a href="pelanggan.php" class="btn-home">MULAI JELAJAH</a>
            </div>
        </section>

        <!-- About -->
        <section id="about">
            <h2>About</h2>

            <div class="about-content">

                <p>
                    Selamat datang di website Bordir Kreatif Timmy Subekti.
                    Website ini dibuat sebagai media informasi dan
                    pengelolaan data transaksi layanan jasa bordir custom.
                </p>

                <p>
                    Melalui website ini, pengguna dapat melihat dan
                    mengelola berbagai data secara terstruktur, mulai dari
                    data kategori, layanan bordir, pelanggan, pesanan,
                    detail pesanan desain, hingga pembayaran.
                </p>

                <p>
                    Website ini juga merupakan salah satu bentuk penerapan
                    ilmu yang saya pelajari dalam bidang pemrograman web
                    dan pengelolaan basis data (<code>db_bordirkreatif_2559201011</code>).
                </p>

                <p>
                    <q>
                        Setiap jahitan adalah karya seni,
                        dan teknologi membuat pengelolaannya lebih presisi.
                    </q>
                </p>

            </div>
        </section>

        <!-- Profile -->
        <section id="profile">
            <h2>Profile</h2>

            <div class="profile-container">

                <div class="profile-photo">
                    <img src="Asset/gallery/profile.jpeg" alt="Foto Profil">
                </div>

                <div class="profile-info">
                    <h3>Timmy Subekti</h3>

                    <p><strong>Status:</strong> Mahasiswa Universitas Muhammadiyah Kotabumi</p>
                    <p><strong>Jurusan:</strong> Teknik dan Ilmu Komputer</p>
                    <p><strong>Prodi:</strong> Sistem dan Teknologi Informasi</p>
                    <p><strong>NPM:</strong> 2559201011</p>
                    <p><strong>Hobi:</strong> Berenang dan Mendengarkan Musik</p>

                    <div class="profile-description">

                        <p>
                            Perkenalkan, saya Timmy Subekti, mahasiswa
                            Universitas Muhammadiyah Kotabumi yang berasal
                            dari Depok dan lahir pada 27 Juli 2007.
                            Saya memiliki ketertarikan dalam bidang
                            teknologi, khususnya pemrograman web,
                            desain, dan pengembangan website.
                        </p>

                        <p>
                            Saya merupakan pribadi yang santai,
                            suka humor, mudah beradaptasi, tetapi tetap
                            bertanggung jawab dan serius dalam menyelesaikan
                            pekerjaan maupun tugas.
                        </p>

                        <p>
                            Saya percaya bahwa setiap proses belajar
                            merupakan kesempatan untuk berkembang,
                            menambah pengalaman, dan menciptakan sesuatu
                            yang bermanfaat.
                        </p>

                        <p>
                            Pesan Singkat:
                            <q>
                                Terus belajar, berani mencoba,
                                dan jangan pernah takut untuk berkembang.
                            </q>
                        </p>

                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery -->
        <section id="galery">
            <h2>Gallery Layanan Bordir</h2>

            <ul class="gallery-container">

                <li class="gallery-card">
                    <figure>
                        <img src="Asset/gallery/bordir_nama.jpg" alt="Bordir Nama">
                        <figcaption>Bordir Nama (Identitas)</figcaption>
                    </figure>
                </li>

                <li class="gallery-card">
                    <figure>
                        <img src="Asset/gallery/bordir_logo_sekolah.jpg" alt="Bordir Logo Sekolah">
                        <figcaption>Bordir Logo Sekolah</figcaption>
                    </figure>
                </li>

                <li class="gallery-card">
                    <figure>
                        <img src="Asset/gallery/bordir_logo_perusahaan.jpg" alt="Bordir Logo Perusahaan">
                        <figcaption>Bordir Logo Perusahaan</figcaption>
                    </figure>
                </li>

                <li class="gallery-card">
                    <figure>
                        <img src="Asset/gallery/bordir_atribut.jpg" alt="Bordir Atribut Organisasi">
                        <figcaption>Bordir Atribut Organisasi</figcaption>
                    </figure>
                </li>

                <li class="gallery-card">
                    <figure>
                        <img src="Asset/gallery/bordir_topi.jpg" alt="Bordir Topi">
                        <figcaption>Bordir Topi (Produk Kreatif)</figcaption>
                    </figure>
                </li>

                <li class="gallery-card">
                    <figure>
                        <img src="Asset/gallery/bordir_tas.jpg" alt="Bordir Tas">
                        <figcaption>Bordir Tas (Produk Kreatif)</figcaption>
                    </figure>
                </li>

            </ul>
        </section>

    </main>

    <!-- Footer -->
    <footer>

        <p>&copy; 2026 BORDIR KREATIF. All rights reserved.</p>

        <p class="social-links">
            <a href="https://www.instagram.com/tmyysbkti?igsh=bTAzcXpyeWphdDcz&amp;utm_source=qr"
               target="_blank" rel="noopener">Instagram</a>

            <a href="https://www.tiktok.com/@coconatsz?_r=1&amp;_t=ZS-973aaA2fRfL"
               target="_blank" rel="noopener">Tiktok</a>

            <a href="https://youtube.com/@timmysubekti-h5c?si=enLf6RyeAuHFX7HO"
               target="_blank" rel="noopener">Youtube</a>
        </p>

        <p>
            Contact:
            <a href="mailto:2559201011@umko.ac.id">
                2559201011@umko.ac.id
            </a>
        </p>

    </footer>

    <script>
        // Animasi saat foto gallery diklik
        document.querySelectorAll('.gallery-card').forEach(function (card) {

            card.addEventListener('click', function () {
                card.classList.remove('clicked');
                void card.offsetWidth;
                card.classList.add('clicked');
            });

            card.addEventListener('animationend', function () {
                card.classList.remove('clicked');
            });

        });
    </script>

</body>
</html>