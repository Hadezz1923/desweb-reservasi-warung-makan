<!-- landing page kontribusi Hanif 2513010779 -->
<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Nikmati hidangan rumahan khas Indonesia di Warung Makan Mb Dina. Pesan meja dan menu favorit Anda.">

    <title>Warung Makan Mb Dina | Rasa Rumahan, Selalu Dirindukan</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="assets/css/kelompok3.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >
</head>

<body>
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

    <footer class="site-footerkelompok3 section-wrapkelompok3">
        <p>
            2026 Warung Makan Mb Dina.
            Rasa rumahan, selalu dirindukan.
        </p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        $(document).ready(function () {
            const halaman = {
                beranda: "halaman_kelompok3/beranda_kelompok3.php",
                menu: "halaman_kelompok3/menu_kelompok3.php",
                galeri: "halaman_kelompok3/galeri_kelompok3.php",
                reservasi: "halaman_kelompok3/reservasi_kelompok3.php",
                tentang: "halaman_kelompok3/tentang_kelompok3.php"
            };

            function muatHalaman(namaHalaman, menuAktif) {
                $("#kontenUtamakelompok3").load(halaman[namaHalaman]);
                $("#menuJelajahiKelompok3 a").removeClass("is-active");
                $(menuAktif).addClass("is-active");
            }

            muatHalaman("beranda", "#menuBerandaKelompok3");

            $("#toggleJelajahiKelompok3").click(function () {
                $("#menuJelajahiKelompok3").slideToggle();
            });

            $("#brandBerandaKelompok3, #menuBerandaKelompok3").click(function (e) {
                e.preventDefault();
                muatHalaman("beranda", "#menuBerandaKelompok3");
            });

            $("#menuMakananKelompok3").click(function (e) {
                e.preventDefault();
                muatHalaman("menu", "#menuMakananKelompok3");
            });

            $("#menuGaleriKelompok3").click(function (e) {
                e.preventDefault();
                muatHalaman("galeri", "#menuGaleriKelompok3");
            });

            $("#menuReservasiKelompok3").click(function (e) {
                e.preventDefault();
                muatHalaman("reservasi", "#menuReservasiKelompok3");
            });

            $("#menuTentangKelompok3").click(function (e) {
                e.preventDefault();
                muatHalaman("tentang", "#menuTentangKelompok3");
            });
        });
    </script>
</body>
</html>
