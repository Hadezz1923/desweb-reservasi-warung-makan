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
            $("#kontenUtamakelompok3").load("halaman_kelompok3/beranda_kelompok3.php");
            $("#menuJelajahiKelompok3 a").removeClass("is-active");
            $("#menuBerandaKelompok3").addClass("is-active");
        });

        $("#btnBookingKelompok3").click(function (e) {
            e.preventDefault();
            $("#kontenUtamakelompok3").load("/form_mahasiswa/2513010757.php");
        });

        $("#btnPreOrderKelompok3").click(function (e) {
            e.preventDefault();
            $("#kontenUtamakelompok3").load("form_mahasiswa/2413010662.php");
        });

        $("#btnPembayaranKelompok3").click(function (e) {
            e.preventDefault();
            $("#kontenUtamakelompok3").load("form_mahasiswa/2513010779.php");
        });
    });
</script>