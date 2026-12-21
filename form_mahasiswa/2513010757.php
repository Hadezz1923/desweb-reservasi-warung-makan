<?php
$areaList2513010757 = [
    'Lesehan',
    'Meja',
    'Area Outdoor',
    'Meja Indoor',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $nama2513010757 = $_POST['nama2513010757'] ?? '';
    $tanggal2513010757 = $_POST['tanggal2513010757'] ?? '';
    $jam2513010757 = $_POST['jam2513010757'] ?? '';
    $jumlah2513010757 = (int) ($_POST['jumlah2513010757'] ?? 1);
    $area2513010757 = $_POST['area2513010757'] ?? '';

    $tanggalTampil2513010757 = date('d-m-Y', strtotime($tanggal2513010757));
    ?>
    <section class="bookingPanel2513010757 card" aria-labelledby="strukTitle2513010757">
        <p class="bookingEyebrow2513010757">Struk Booking</p>
        <h2 id="strukTitle2513010757">Reservasi berhasil dicatat</h2>
        <div class="bookingReceiptRow2513010757">
            <span>Nama Pemesan</span>
            <strong><?= $nama2513010757 ?></strong>
        </div>
        <div class="bookingReceiptRow2513010757">
            <span>Tanggal</span>
            <strong><?= $tanggalTampil2513010757 ?></strong>
        </div>
        <div class="bookingReceiptRow2513010757">
            <span>Jam Kedatangan</span>
            <strong><?= $jam2513010757 ?></strong>
        </div>
        <div class="bookingReceiptRow2513010757">
            <span>Jumlah Orang</span>
            <strong><?= $jumlah2513010757 ?> orang</strong>
        </div>
        <div class="bookingReceiptRow2513010757">
            <span>Area</span>
            <strong><?= $area2513010757 ?></strong>
        </div>
        <p class="bookingReceiptNote2513010757">Simpan ringkasan ini sebagai bukti booking. Reservasi ini tidak memproses pembayaran.</p>
    </section>

    <section class="bookingPanel2513010757 bookingSuccess2513010757 card">
        <h2>Terima kasih sudah melakukan booking!</h2>
        <p>Terima kasih, <?= $nama2513010757 ?>. Tempat akan disiapkan sesuai detail kunjungan Anda.</p>
    </section>
    <?php
    exit;
}
?>
<style>
    .bookingWrapper2513010757 {
        width: min(100% - 32px, 760px);
        margin: 40px auto;
        padding: 0;
        color: #512719;
    }

    .bookingPanel2513010757 {
        padding: 32px;
        border: 1px solid rgba(100, 63, 39, .08);
        border-radius: 20px;
        background: #fffefd;
        box-shadow: 0 12px 34px rgba(83, 52, 27, .08);
        color: #512719;
    }

    .bookingEyebrow2513010757 {
        margin: 0 0 8px;
        color: #c90f2f;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .bookingPanel2513010757 h2 {
        margin: 0 0 12px;
        color: #512719;
        font-size: 32px;
        line-height: 1.1;
    }

    .bookingIntro2513010757,
    .bookingReceiptNote2513010757 {
        margin: 0;
        color: #75594e;
        font-size: 14px;
        line-height: 1.6;
    }

    .fotoProfil2513010757 {
        display: block;
        width: 160px;
        height: 160px;
        margin: 20px 0;
        border: 4px solid #ffe8df;
        border-radius: 8px;
        object-fit: cover;
        object-position: center;
    }

    .bookingForm2513010757 label {
        display: grid;
        gap: 8px;
        color: #512719;
        font-size: 14px;
        font-weight: 700;
    }

    .bookingForm2513010757 input,
    .bookingForm2513010757 select {
        width: 100%;
        min-height: 48px;
        padding: 12px 14px;
        border: 1px solid #e7d5c0;
        border-radius: 12px;
        background: #fff;
        color: #512719;
        font: inherit;
    }

    .bookingActions2513010757 {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        margin-top: 8px;
    }

    .bookingButton2513010757 {
        min-height: 52px;
        border: 0;
        border-radius: 12px;
        background: #c90f2f;
        color: #fff;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
    }

    .bookingButton2513010757:hover {
        background: #a90926;
    }

    .bookingResetButton2513010757 {
        min-height: 52px;
        padding: 0 20px;
        border: 1px solid #dfcdb8;
        border-radius: 12px;
        background: #fff7eb;
        color: #512719;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: background 160ms ease, border-color 160ms ease, color 160ms ease;
    }

    .bookingResetButton2513010757:hover {
        border-color: #c90f2f;
        background: #fff0f0;
        color: #c90f2f;
    }

    .bookingReceiptRow2513010757 {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f0dfc8;
    }

    .bookingSuccess2513010757 {
        border-color: #b7ddbe;
        background: #f1fff3;
    }

    .bookingSuccess2513010757 h2 {
        color: #26733a;
    }

    /* Style yang diterapkan melalui jQuery .addClass() pada #output2513010757 */
    .kotakHasil2513010757 {
        display: grid;
        gap: 18px;
        margin-top: 24px;
        padding: 20px;
        border-left: 6px solid #c90f2f;
        border-radius: 22px;
        background: #fff3e6;
    }

    .hasilBayangan2513010757 {
        box-shadow: 0 6px 16px rgba(0, 0, 0, .12);
        animation: fadeInOutput2513010757 220ms ease;
    }

    @keyframes fadeInOutput2513010757 {
        from {
            opacity: 0;
            transform: translateY(8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 720px) {
        .bookingActions2513010757 {
            grid-template-columns: 1fr;
        }

        .bookingReceiptRow2513010757 {
            flex-direction: column;
            gap: 4px;
        }
    }

    @media (max-width: 350px) {
        .fotoProfil2513010757 {
            border-radius: 50%;
        }
    }
</style>

<section class="bookingWrapper2513010757 container-sm" aria-labelledby="bookingTitle2513010757">
    <section class="bookingPanel2513010757 card">
        <p class="bookingEyebrow2513010757">Booking Meja - NIM 2513010757</p>
        <h2 id="bookingTitle2513010757">Siapkan tempat untuk kunjunganmu</h2>
        <p class="bookingIntro2513010757">Isi detail kedatangan dan kami siapkan tempat yang nyaman untuk Anda.</p>
        <img class="fotoProfil2513010757" src="https://images.unsplash.com/photo-1574158622682-e40e69881006?q=80&w=880&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="Foto profil 2513010757" width="160" height="160" />

        <form class="bookingForm2513010757 d-grid gap-3 mt-4" id="form2513010757" name="form2513010757" method="post" action="form_mahasiswa/2513010757.php">
            <label class="form-label" for="nama2513010757">
                Nama Pemesan
                <input class="form-control" id="nama2513010757" name="nama2513010757" type="text" maxlength="100" placeholder="Masukkan nama Anda" autocomplete="name" required>
            </label>

            <label class="form-label" for="tanggal2513010757">
                Tanggal
                <input class="form-control" id="tanggal2513010757" name="tanggal2513010757" type="date" required>
            </label>

            <label class="form-label" for="jam2513010757">
                Jam Kedatangan
                <input class="form-control" id="jam2513010757" name="jam2513010757" type="time" required>
            </label>

            <label class="form-label" for="jumlah2513010757">
                Jumlah Orang
                <input class="form-control" id="jumlah2513010757" name="jumlah2513010757" type="number" min="1" max="50" value="1" required>
            </label>

            <label class="form-label" for="area2513010757">
                Area
                <select class="form-select" id="area2513010757" name="area2513010757" required>
                    <option value="">Pilih area</option>
                    <?php foreach ($areaList2513010757 as $areaItem2513010757): ?>
                        <option value="<?= $areaItem2513010757 ?>">
                            <?= $areaItem2513010757 ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <div class="bookingActions2513010757">
                <button class="bookingButton2513010757 btn btn-danger" id="kirim2513010757" name="kirim2513010757" type="button">
                    Simpan reservasi
                </button>
                <button class="bookingResetButton2513010757 btn btn-outline-secondary" id="hapus2513010757" name="hapus2513010757" type="button">
                    Hapus struk
                </button>
            </div>
        </form>
    </section>

    <div id="output2513010757" aria-live="polite"></div>
</section>

<script>
    $(document).ready(function () {
        $("#kirim2513010757").click(function () {
            if (!$("#form2513010757")[0].reportValidity()) {
                return;
            }

            $.ajax({
                url: "form_mahasiswa/2513010757.php",
                type: "POST",
                data: $("#form2513010757").serialize(),
                success: function (result) {
                    $("#output2513010757").html(result);
                    $("#output2513010757").addClass("kotakHasil2513010757 hasilBayangan2513010757");
                }
            });
        });

        $("#hapus2513010757").click(function () {
            $("#output2513010757").empty();
            $("#output2513010757").removeClass("kotakHasil2513010757 hasilBayangan2513010757");
        });
    });
</script>
