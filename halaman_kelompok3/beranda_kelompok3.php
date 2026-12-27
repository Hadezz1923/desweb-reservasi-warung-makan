<section class="herokelompok3" section-wrapkelompok3" id="homekelompok3">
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
            alt="Hidangan gado-gado dan selat ditemani es teh">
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
    $(document).ready(function() {
        $("#btnLihatMenuKelompok3").click(function(e) {
            e.preventDefault();
            $("#kontenUtamakelompok3").load("halaman_kelompok3/menu_kelompok3.php");
            $("#menuJelajahiKelompok3 a").removeClass("is-active");
            $("#menuMakananKelompok3").addClass("is-active");
        });
    });
</script>