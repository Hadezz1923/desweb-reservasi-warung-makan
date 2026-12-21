<?php
$menuHarga2513010779 = [
    'Ayam Bakar' => 25000,
    'Gado-gado' => 15000,
    'Lotek' => 14000,
    'Selat' => 22000,
    'Sop Ayam' => 18000,
    'Sop Galantin' => 20000,
];

$metodeList2513010779 = [
    'Tunai',
    'QRIS',
    'Transfer Bank',
    'E-Wallet',
];

$rupiah2513010779 = static function (int $nilai2513010779): string {
    return 'Rp' . number_format($nilai2513010779, 0, ',', '.');
};

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $nama2513010779 = $_POST['nama2513010779'] ?? '';
    $menuDipilih2513010779 = $_POST['menu2513010779'] ?? '';
    $jumlah2513010779 = (int) ($_POST['jumlah2513010779'] ?? 1);
    $meja2513010779 = (int) ($_POST['meja2513010779'] ?? 1);
    $metode2513010779 = $_POST['metode2513010779'] ?? '';
    $catatan2513010779 = $_POST['catatan2513010779'] ?? '';

    $hargaSatuan2513010779 = $menuHarga2513010779[$menuDipilih2513010779] ?? 0;
    $total2513010779 = $hargaSatuan2513010779 * $jumlah2513010779;
    ?>
    <section class="pembayaranPanel2513010779 card" aria-labelledby="strukTitle2513010779">
        <p class="pembayaranEyebrow2513010779">Struk Pesanan</p>
        <h2 id="strukTitle2513010779">Ringkasan pembayaran</h2>
        <div class="pembayaranReceiptRow2513010779">
            <span>Nama Pemesan</span>
            <strong><?= $nama2513010779 ?></strong>
        </div>
        <div class="pembayaranReceiptRow2513010779">
            <span>Menu</span>
            <strong><?= $menuDipilih2513010779 ?></strong>
        </div>
        <div class="pembayaranReceiptRow2513010779">
            <span>Harga Satuan</span>
            <strong><?= $rupiah2513010779($hargaSatuan2513010779) ?></strong>
        </div>
        <div class="pembayaranReceiptRow2513010779">
            <span>Jumlah Porsi</span>
            <strong><?= $jumlah2513010779 ?></strong>
        </div>
        <div class="pembayaranReceiptRow2513010779">
            <span>Nomor Meja</span>
            <strong>Meja <?= $meja2513010779 ?></strong>
        </div>
        <div class="pembayaranReceiptRow2513010779">
            <span>Metode Pembayaran</span>
            <strong><?= $metode2513010779 ?></strong>
        </div>
        <?php if ($catatan2513010779 !== ''): ?>
            <div class="pembayaranReceiptRow2513010779">
                <span>Catatan</span>
                <strong><?= $catatan2513010779 ?></strong>
            </div>
        <?php endif; ?>
        <p class="pembayaranReceiptTotal2513010779">Total: <?= $rupiah2513010779($total2513010779) ?></p>
        <p class="pembayaranReceiptNote2513010779">Ini adalah simulasi pembayaran untuk pesanan Anda.</p>
    </section>

    <section class="pembayaranPanel2513010779 pembayaranSuccess2513010779 card">
        <h2>Pembayaran berhasil dicatat!</h2>
        <p>Terima kasih, <?= $nama2513010779 ?>. Pesanan Anda untuk Meja <?= $meja2513010779 ?> sudah tercatat.</p>
    </section>
    <?php
    exit;
}
?>
<style>
    .pembayaranWrapper2513010779 {
        width: min(100% - 32px, 760px);
        margin: 40px auto;
        padding: 0;
        color: #512719;
    }

    .pembayaranPanel2513010779 {
        padding: 32px;
        border: 1px solid rgba(100, 63, 39, .08);
        border-radius: 20px;
        background: #fffefd;
        box-shadow: 0 12px 34px rgba(83, 52, 27, .08);
        color: #512719;
    }

    .pembayaranEyebrow2513010779 {
        margin: 0 0 8px;
        color: #c90f2f;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .pembayaranPanel2513010779 h2 {
        margin: 0 0 12px;
        color: #512719;
        font-size: 32px;
        line-height: 1.1;
    }

    .pembayaranIntro2513010779 {
        margin: 0;
        color: #75594e;
        font-size: 14px;
        line-height: 1.6;
    }

    .fotoProfil2513010779 {
        display: block;
        width: 160px;
        height: 160px;
        margin: 20px 0;
        border: 4px solid #ffe8df;
        border-radius: 8px;
        object-fit: cover;
        object-position: center;
    }

    .pembayaranForm2513010779 {
        display: grid;
        gap: 16px;
        margin-top: 24px;
    }

    .pembayaranForm2513010779 label {
        display: grid;
        gap: 8px;
        color: #512719;
        font-size: 14px;
        font-weight: 700;
    }

    .pembayaranForm2513010779 input,
    .pembayaranForm2513010779 select,
    .pembayaranForm2513010779 textarea {
        width: 100%;
        min-height: 48px;
        padding: 12px 14px;
        border: 1px solid #e7d5c0;
        border-radius: 12px;
        background: #fff;
        color: #512719;
        font: inherit;
    }

    .pembayaranForm2513010779 textarea {
        min-height: 100px;
        resize: vertical;
    }

    .pembayaranActions2513010779 {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        margin-top: 8px;
    }

    .pembayaranButton2513010779 {
        min-height: 52px;
        border: 0;
        border-radius: 12px;
        background: #c90f2f;
        color: #fff;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
    }

    .pembayaranButton2513010779:hover {
        background: #a90926;
    }

    .pembayaranResetButton2513010779 {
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

    .pembayaranResetButton2513010779:hover {
        border-color: #c90f2f;
        background: #fff0f0;
        color: #c90f2f;
    }

    .pembayaranReceiptRow2513010779 {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f0dfc8;
    }

    .pembayaranReceiptTotal2513010779 {
        margin: 14px 0 6px;
        color: #c90f2f;
        font-size: 20px;
        font-weight: 800;
    }

    .pembayaranReceiptNote2513010779 {
        margin: 0;
        color: #75594e;
        font-size: 14px;
        line-height: 1.6;
    }

    .pembayaranSuccess2513010779 {
        border-color: #b7ddbe;
        background: #f1fff3;
    }

    .pembayaranSuccess2513010779 h2 {
        color: #26733a;
    }

    /* Style yang diterapkan melalui jQuery .addClass() pada #output2513010779 */
    .outputAktif2513010779 {
        display: grid;
        gap: 18px;
        margin-top: 24px;
        padding: 20px;
        border: 2px solid #b7ddbe;
        border-radius: 22px;
        background: #f7fff8;
        box-shadow: 0 12px 30px rgba(38, 115, 58, .1);
    }

    .outputTampil2513010779 {
        animation: fadeInOutput2513010779 220ms ease;
    }

    @keyframes fadeInOutput2513010779 {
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
        .pembayaranActions2513010779 {
            grid-template-columns: 1fr;
        }

        .pembayaranReceiptRow2513010779 {
            flex-direction: column;
            gap: 4px;
        }
    }

    @media (max-width: 350px) {
        .fotoProfil2513010779 {
            border-radius: 50%;
        }
    }
</style>

<section class="pembayaranWrapper2513010779 container-sm" aria-labelledby="pembayaranTitle2513010779">
    <section class="pembayaranPanel2513010779 card">
        <p class="pembayaranEyebrow2513010779">Pembayaran - NIM 2513010779</p>
        <h2 id="pembayaranTitle2513010779">Pesan menu favorit</h2>
        <p class="pembayaranIntro2513010779">Isi data pesanan untuk melihat ringkasan dan total pembayaran.</p>
        <img class="fotoProfil2513010779" src="https://media1.tenor.com/m/YPs5Kl8GOu8AAAAd/curren-chan-uma-musume.gif" alt="GIF profil sementara Curren-chan" width="160" height="160" />

        <form class="pembayaranForm2513010779 d-grid gap-3 mt-4" id="form2513010779" name="form2513010779" method="post" action="form_mahasiswa/2513010779.php">
            <label class="form-label" for="nama2513010779">
                Nama Pemesan
                <input class="form-control" id="nama2513010779" name="nama2513010779" type="text" maxlength="100" placeholder="Masukkan nama Anda" required>
            </label>

            <label class="form-label" for="menu2513010779">
                Menu Makanan
                <select class="form-select" id="menu2513010779" name="menu2513010779" required>
                    <option value="">Pilih menu</option>
                    <?php foreach ($menuHarga2513010779 as $namaMenu2513010779 => $harga2513010779): ?>
                        <option value="<?= $namaMenu2513010779 ?>">
                            <?= $namaMenu2513010779 ?> - <?= $rupiah2513010779($harga2513010779) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="form-label" for="jumlah2513010779">
                Jumlah Porsi
                <input class="form-control" id="jumlah2513010779" name="jumlah2513010779" type="number" min="1" max="20" value="1" required>
            </label>

            <label class="form-label" for="meja2513010779">
                Nomor Meja
                <input class="form-control" id="meja2513010779" name="meja2513010779" type="number" min="1" max="30" value="1" required>
            </label>

            <label class="form-label" for="metode2513010779">
                Metode Pembayaran
                <select class="form-select" id="metode2513010779" name="metode2513010779" required>
                    <option value="">Pilih metode pembayaran</option>
                    <?php foreach ($metodeList2513010779 as $metodeItem2513010779): ?>
                        <option value="<?= $metodeItem2513010779 ?>">
                            <?= $metodeItem2513010779 ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="form-label" for="catatan2513010779">
                Catatan Pesanan (Opsional)
                <textarea class="form-control" id="catatan2513010779" name="catatan2513010779" maxlength="200" placeholder="Contoh: sambal dipisah, tidak pedas"></textarea>
            </label>

            <div class="pembayaranActions2513010779">
                <button class="pembayaranButton2513010779 btn btn-danger" id="kirim2513010779" name="kirim2513010779" type="button">
                    Bayar dan tampilkan struk
                </button>
                <button class="pembayaranResetButton2513010779 btn btn-outline-secondary" id="hapus2513010779" name="hapus2513010779" type="button">
                    Hapus hasil
                </button>
            </div>
        </form>
    </section>

    <div id="output2513010779" aria-live="polite"></div>
</section>

<script>
    $(document).ready(function () {
        $("#kirim2513010779").click(function () {
            if (!$("#form2513010779")[0].reportValidity()) {
                return;
            }

            $.ajax({
                url: "form_mahasiswa/2513010779.php",
                type: "POST",
                data: $("#form2513010779").serialize(),
                success: function (result) {
                    $("#output2513010779").html(result);
                    $("#output2513010779").addClass("outputAktif2513010779 outputTampil2513010779");
                }
            });
        });

        $("#hapus2513010779").click(function () {
            $("#output2513010779").empty();
            $("#output2513010779").removeClass("outputAktif2513010779 outputTampil2513010779");
        });
    });
</script>
