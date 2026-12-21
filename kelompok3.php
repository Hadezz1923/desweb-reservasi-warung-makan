<?php
$konten = $_GET['konten'] ?? '';

if ($konten === 'beranda') {
    ?>
    <section class="herokelompok3 section-wrapkelompok3" id="homekelompok3">
        <div class="hero-copykelompok3">
            <p class="eyebrowkelompok3">
                HANGAT, LEZAT, DAN SELALU DIRINDUKAN
            </p>

            <h1>
                Rasa rumahan,<br>
                bikin <span>ingin kembali.</span>
            </h1>

            <p class="hero-descriptionkelompok3">
                Nikmati hidangan khas Nusantara yang dimasak dengan sepenuh hati.
                Dari ayam bakar berbumbu hingga sop hangat, selalu ada menu
                yang pas untuk menemani waktu makanmu.
            </p>

            <div class="hero-actionskelompok3">
                <a class="buttonkelompok3 button-secondarykelompok3" id="btnLihatMenuKelompok3" href="#menukelompok3">
                    Lihat Menu
                </a>
            </div>

            <div class="feature-listkelompok3">
                <div class="feature-cardkelompok3">
                    <span>
                        <strong>Cepat dan Praktis</strong>
                        <small>Pesan tanpa antre</small>
                    </span>
                </div>

                <div class="feature-cardkelompok3">
                    <span>
                        <strong>Dimasak Segar</strong>
                        <small>Hangat setiap hari</small>
                    </span>
                </div>

                <div class="feature-cardkelompok3">
                    <span>
                        <strong>Rasa Rumahan</strong>
                        <small>Dibuat dengan hati</small>
                    </span>
                </div>
            </div>
        </div>

        <div class="hero-visualkelompok3">
            <img
                src="assets/images/Indonesian Feast with Iced Tea.png"
                alt="Hidangan gado-gado dan selat ditemani es teh"
            >
        </div>
    </section>

    <section class="stepskelompok3 section-wrapkelompok3">
        <article class="step-cardkelompok3">
            <span class="step-numberkelompok3">01.</span>
            <h2>Booking Meja</h2>
            <p>
                Pilih waktu kunjungan dan siapkan tempat untuk makan
                bersama orang tersayang.
            </p>
        </article>

        <article class="step-cardkelompok3">
            <span class="step-numberkelompok3 step-orangekelompok3">02.</span>
            <h2>Pre-Order Menu</h2>
            <p>
                Pilih hidangan favorit lebih awal agar makanan siap
                saat kamu tiba.
            </p>
        </article>

        <article class="step-cardkelompok3">
            <span class="step-numberkelompok3 step-goldkelompok3">03.</span>
            <h2>Pembayaran Mudah</h2>
            <p>
                Tanyakan pilihan pembayaran yang tersedia langsung
                kepada tim kami.
            </p>
        </article>
    </section>

    <script>
        $(document).ready(function () {
            $("#btnLihatMenuKelompok3").click(function (e) {
                e.preventDefault();
                $("#kontenUtamakelompok3").load("kelompok3.php?konten=menu");
                $("#menuJelajahiKelompok3 a").removeClass("is-active");
                $("#menuMakananKelompok3").addClass("is-active");
            });
        });
    </script>
    <?php
    exit;
}

if ($konten === 'menu') {
    ?>
    <section class="menu-sectionkelompok3 section-wrapkelompok3" id="menukelompok3" aria-labelledby="menuGalleryTitlekelompok3">
        <div class="section-headingkelompok3">
            <p class="eyebrowkelompok3">DARI DAPUR KAMI</p>
            <h2 id="menuGalleryTitlekelompok3">Menu favorit <span>pilihan keluarga.</span></h2>
            <p>Hidangan sederhana dengan rasa yang selalu bikin rindu.</p>
        </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 menu-gridkelompok3">
            <div class="col">
                <article class="dish-cardkelompok3">
                    <img src="assets/images/ayam_bakar.webp" alt="Ayam bakar">
                    <div class="dish-copykelompok3">
                        <h3>Ayam Bakar</h3>
                        <p>Ayam berbumbu yang dibakar hingga harum.</p>
                    </div>
                </article>
            </div>
            <div class="col">
                <article class="dish-cardkelompok3">
                    <img src="assets/images/gado_gado.webp" alt="Gado-gado">
                    <div class="dish-copykelompok3">
                        <h3>Gado-gado</h3>
                        <p>Aneka sayuran dengan siraman saus kacang.</p>
                    </div>
                </article>
            </div>
            <div class="col">
                <article class="dish-cardkelompok3">
                    <img src="assets/images/lotek.webp" alt="Lotek">
                    <div class="dish-copykelompok3">
                        <h3>Lotek</h3>
                        <p>Sayuran segar dengan bumbu kacang khas.</p>
                    </div>
                </article>
            </div>
            <div class="col">
                <article class="dish-cardkelompok3">
                    <img src="assets/images/selat.webp" alt="Selat">
                    <div class="dish-copykelompok3">
                        <h3>Selat</h3>
                        <p>Hidangan khas Jawa dengan kuah gurih-manis.</p>
                    </div>
                </article>
            </div>
            <div class="col">
                <article class="dish-cardkelompok3">
                    <img src="assets/images/sop_ayam.webp" alt="Sop ayam">
                    <div class="dish-copykelompok3">
                        <h3>Sop Ayam</h3>
                        <p>Kuah gurih hangat dengan ayam dan sayuran.</p>
                    </div>
                </article>
            </div>
            <div class="col">
                <article class="dish-cardkelompok3">
                    <img src="assets/images/sop_galantin.webp" alt="Sop galantin">
                    <div class="dish-copykelompok3">
                        <h3>Sop Galantin</h3>
                        <p>Sop hangat dengan galantin dan sayuran.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <?php
    exit;
}

if ($konten === 'galeri') {
    ?>
    <section class="gallery-sectionkelompok3 section-wrapkelompok3" id="gallerykelompok3">
        <div class="section-headingkelompok3">
            <p class="eyebrowkelompok3">GALERI MAKANAN</p>
            <h2>Galeri <span>hidangan kami.</span></h2>
            <p>Berbagai hidangan lezat khas Warung Makan Mb Dina.</p>
        </div>

        <div class="row g-3 gallery-gridkelompok3">
            <div class="gallery-itemkelompok3">
                <img src="assets/images/ayam_bakar.webp" alt="Ayam Bakar">
            </div>
            <div class="gallery-itemkelompok3">
                <img src="assets/images/gado_gado.webp" alt="Gado-gado">
            </div>
            <div class="gallery-itemkelompok3">
                <img src="assets/images/lotek.webp" alt="Lotek">
            </div>
            <div class="gallery-itemkelompok3">
                <img src="assets/images/selat.webp" alt="Selat">
            </div>
            <div class="gallery-itemkelompok3">
                <img src="assets/images/sop_ayam.webp" alt="Sop Ayam">
            </div>
            <div class="gallery-itemkelompok3">
                <img src="assets/images/sop_galantin.webp" alt="Sop Galantin">
            </div>
        </div>
    </section>
    <?php
    exit;
}

if ($konten === 'reservasi') {
    ?>
    <section class="reservasi-herokelompok3 section-wrapkelompok3" id="reservasiKelompok3">
        <div class="section-headingkelompok3 reservasi-headingkelompok3">
            <p class="eyebrowkelompok3">PILIH LAYANAN RESERVASI</p>
            <h2>Reservasi <span>tanpa ribet.</span></h2>
        </div>

        <div class="reservasi-gridkelompok3">
            <a class="reservasi-cardkelompok3" id="btnKembaliKelompok3" href="#homekelompok3">
                Kembali
            </a>
            <a class="reservasi-cardkelompok3" id="btnBookingKelompok3" href="#booking">
                Booking Meja
            </a>
            <a class="reservasi-cardkelompok3" id="btnPreOrderKelompok3" href="#pre-order">
                Pre-Order
            </a>
            <a class="reservasi-cardkelompok3" id="btnPembayaranKelompok3" href="#pembayaran">
                Pembayaran
            </a>
        </div>
    </section>

    <script>
        $(document).ready(function () {
            $("#btnKembaliKelompok3").click(function (e) {
                e.preventDefault();
                $("#kontenUtamakelompok3").load("kelompok3.php?konten=beranda");
                $("#menuJelajahiKelompok3 a").removeClass("is-active");
                $("#menuBerandaKelompok3").addClass("is-active");
            });

            $("#btnBookingKelompok3").click(function (e) {
                e.preventDefault();
                $("#kontenUtamakelompok3").load("form_mahasiswa/2513010757.php");
            });

            $("#btnPreOrderKelompok3").click(function (e) {
                e.preventDefault();
                $("#kontenUtamakelompok3").load("kelompok3.php?konten=pre-order");
            });

            $("#btnPembayaranKelompok3").click(function (e) {
                e.preventDefault();
                $("#kontenUtamakelompok3").load("form_mahasiswa/2513010779.php");
                
            });
        });
    </script>
    <?php
    exit;
}

if ($konten === 'tentang') {
    ?>
    <section class="about-sectionkelompok3 section-wrapkelompok3" id="tentangkelompok3">
        <div>
            <p class="eyebrowkelompok3">SELAMAT DATANG</p>
            <h2>
                Tempat makan nyaman,
                <span>rasa penuh kenangan.</span>
            </h2>
        </div>

        <p>
            Warung Makan Mb Dina menyajikan hidangan rumahan khas Indonesia
            untuk dinikmati bersama keluarga dan teman.
        </p>
    </section>
    <?php
    exit;
}

if ($konten === 'booking') {
    $reservasiBookingStyles = true;
    include __DIR__ . '/form_mahasiswa/2513010757.php';
    unset($reservasiBookingStyles);
    include __DIR__ . '/form_mahasiswa/2513010757.php';
    exit;
}

if ($konten === 'pre-order') {
    $reservasiPreOrderStyles = true;
    include __DIR__ . '/form_mahasiswa/2413010662.php';
    unset($reservasiPreOrderStyles);
    include __DIR__ . '/form_mahasiswa/2413010662.php';
    exit;
}
?>

<!-- landing page kontribusi Hanif 2513010779 -->
<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Nikmati hidangan rumahan khas Indonesia di Warung Makan Mb Dina. Pesan meja dan menu favorit Anda.">

    <title>Warung Makan Mb Dina | Rasa Rumahan, Selalu Dirindukan</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- CSS utama kelompok -->
    <link rel="stylesheet" href="assets/css/kelompok3.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >
</head>

<body>

    <!-- ===================================
         HEADER DAN NAVIGASI
    ==================================== -->

    <header class="site-headerkelompok3">
        <div class="navbarkelompok3">
            <a class="brandkelompok3" id="brandBerandaKelompok3" href="#homekelompok3">
                <img src="assets/images/logo_persegi.png" alt="">
                <span>WARUNG MAKAN<strong>MB DINA</strong></span>
            </a>
        </div>
    </header>

    <main>
        <div class="container-sm page-layoutkelompok3 py-4">
            <div class="row g-4">
                <aside class="col-12 col-md-4" aria-label="Navigasi halaman">
                    <div class="sidebar-panelkelompok3">
                        <button
                            type="button"
                            class="sidebar-dropdown-togglekelompok3"
                            id="toggleJelajahiKelompok3"
                        >
                            <span>JELAJAHI WARUNG</span>
                        </button>
                        <h2>Rasa dekat,<br />pilihan lengkap.</h2>
                        <nav class="sidebar-linkskelompok3" id="menuJelajahiKelompok3" aria-label="Navigasi konten">
                            <a id="menuBerandaKelompok3" href="#homekelompok3" class="is-active">Beranda</a>
                            <a id="menuMakananKelompok3" href="#menukelompok3">Menu</a>
                            <a id="menuGaleriKelompok3" href="#gallerykelompok3">Galeri hidangan</a>
                            <a id="menuReservasiKelompok3" href="#reservasiKelompok3">Reservasi</a>
                            <a id="menuTentangKelompok3" href="#tentangkelompok3">Tentang kami</a>
                        </nav>
                    </div>
                </aside>

                <div class="col-12 col-md-8 page-contentkelompok3">
                    <div id="kontenUtamakelompok3"></div>
                </div>
            </div>
        </div>
    </main>

    <!-- ===================================
         FOOTER
    ==================================== -->

    <footer class="site-footerkelompok3 section-wrapkelompok3">
        <p>
            2026 Warung Makan Mb Dina.
            Rasa rumahan, selalu dirindukan.
        </p>
    </footer>

    <!-- jQuery dan Bootstrap JavaScript -->
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        $(document).ready(function () {
            // Memuat konten awal Beranda menggunakan .load()
            $("#kontenUtamakelompok3").load("kelompok3.php?konten=beranda");

            // Toggle dropdown menu menggunakan .slideToggle()
            $("#toggleJelajahiKelompok3").click(function () {
                $("#menuJelajahiKelompok3").slideToggle();
            });

            // Memuat setiap konten menu menggunakan .load()
            $("#brandBerandaKelompok3, #menuBerandaKelompok3").click(function (e) {
                e.preventDefault();
                $("#kontenUtamakelompok3").load("kelompok3.php?konten=beranda");
                $("#menuJelajahiKelompok3 a").removeClass("is-active");
                $("#menuBerandaKelompok3").addClass("is-active");
            });

            $("#menuMakananKelompok3").click(function (e) {
                e.preventDefault();
                $("#kontenUtamakelompok3").load("kelompok3.php?konten=menu");
                $("#menuJelajahiKelompok3 a").removeClass("is-active");
                $("#menuMakananKelompok3").addClass("is-active");
            });

            $("#menuGaleriKelompok3").click(function (e) {
                e.preventDefault();
                $("#kontenUtamakelompok3").load("kelompok3.php?konten=galeri");
                $("#menuJelajahiKelompok3 a").removeClass("is-active");
                $("#menuGaleriKelompok3").addClass("is-active");
            });

            $("#menuReservasiKelompok3").click(function (e) {
                e.preventDefault();
                $("#kontenUtamakelompok3").load("kelompok3.php?konten=reservasi");
                $("#menuJelajahiKelompok3 a").removeClass("is-active");
                $("#menuReservasiKelompok3").addClass("is-active");
            });

            $("#menuTentangKelompok3").click(function (e) {
                e.preventDefault();
                $("#kontenUtamakelompok3").load("kelompok3.php?konten=tentang");
                $("#menuJelajahiKelompok3 a").removeClass("is-active");
                $("#menuTentangKelompok3").addClass("is-active");
            });
        });
    </script>
</body>
</html>
