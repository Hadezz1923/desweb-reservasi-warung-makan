<?php
$menuHarga2413010662 = [
    'Ayam Bakar' => 25000,
    'Gado-gado' => 15000,
    'Lotek' => 14000,
    'Selat' => 22000,
    'Sop Ayam' => 18000,
    'Sop Galantin' => 20000,
];

$rupiah2413010662 = static function (int $nilai2413010662): string {
    return 'Rp' . number_format($nilai2413010662, 0, ',', '.');
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama2413010662 = $_POST['nama2413010662'];
    $menuDipilih2413010662 = $_POST['menu2413010662'];
    $jumlah2413010662 = (int) ($_POST['jumlah2413010662']);
    $tanggal2413010662 = $_POST['tanggal2413010662'];
    $catatan2413010662 = $_POST['catatan2413010662'];

    $hargaSatuan2413010662 = $menuHarga2413010662[$menuDipilih2413010662];
    $total2413010662 = $hargaSatuan2413010662 * $jumlah2413010662;
    ?>
    <section class="preOrderPanel2413010662 card" aria-labelledby="strukTitle2413010662">
        <p class="preOrderEyebrow2413010662">Struk Pre-Order</p>
        <h2 id="strukTitle2413010662">Ringkasan pesanan</h2>
        <div class="preOrderReceiptRow2413010662">
            <span>Nama Pemesan</span>
            <strong><?= $nama2413010662 ?></strong>
        </div>
        <div class="preOrderReceiptRow2413010662">
            <span>Menu</span>
            <strong><?= $menuDipilih2413010662 ?></strong>
        </div>
        <div class="preOrderReceiptRow2413010662">
            <span>Harga Satuan</span>
            <strong><?= $rupiah2413010662($hargaSatuan2413010662) ?></strong>
        </div>
        <div class="preOrderReceiptRow2413010662">
            <span>Jumlah</span>
            <strong><?= $jumlah2413010662 ?></strong>
        </div>
        <div class="preOrderReceiptRow2413010662">
            <span>Tanggal Ambil</span>
            <strong><?= $tanggal2413010662 ?></strong>
        </div>
        <?php if ($catatan2413010662 !== ''): ?>
            <div class="preOrderReceiptRow2413010662">
                <span>Catatan</span>
                <strong><?= $catatan2413010662 ?></strong>
            </div>
        <?php endif; ?>
        <p class="preOrderReceiptTotal2413010662">Total: <?= $rupiah2413010662($total2413010662) ?></p>
        <p class="preOrderReceiptNote2413010662">Pesanan pre-order akan disiapkan sesuai tanggal yang dipilih.</p>
    </section>

    <section class="preOrderPanel2413010662 preOrderSuccess2413010662 card">
        <h2>Pre-Order berhasil!</h2>
        <p>Terima kasih, <?= $nama2413010662 ?>. Pesananmu sudah tercatat.</p>
    </section>
    <?php
    exit;
}
?>
<style>
    .preOrderWrapper2413010662 {
        width: min(100% - 32px, 760px);
        margin: 40px auto;
        padding: 0;
        color: #512719;
    }

    .preOrderPanel2413010662 {
        padding: 32px;
        border: 1px solid rgba(100, 63, 39, .08);
        border-radius: 20px;
        background: #fffefd;
        box-shadow: 0 12px 34px rgba(83, 52, 27, .08);
        color: #512719;
    }

    .preOrderEyebrow2413010662 {
        margin: 0 0 8px;
        color: #c90f2f;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .preOrderPanel2413010662 h2 {
        margin: 0 0 12px;
        color: #512719;
        font-size: 32px;
        line-height: 1.1;
    }

    .preOrderIntro2413010662 {
        margin: 0;
        color: #75594e;
        font-size: 14px;
        line-height: 1.6;
    }

    .fotoProfil2413010662 {
        display: block;
        width: 160px;
        height: 160px;
        margin: 20px 0;
        border: 4px solid #ffe8df;
        border-radius: 8px;
        object-fit: cover;
        object-position: center;
    }

    .preOrderForm2413010662 {
        display: grid;
        gap: 16px;
        margin-top: 24px;
    }

    .preOrderForm2413010662 label {
        display: grid;
        gap: 8px;
        color: #512719;
        font-size: 14px;
        font-weight: 700;
    }

    .preOrderForm2413010662 input,
    .preOrderForm2413010662 select,
    .preOrderForm2413010662 textarea {
        width: 100%;
        min-height: 48px;
        padding: 12px 14px;
        border: 1px solid #e7d5c0;
        border-radius: 12px;
        background: #fff;
        color: #512719;
        font: inherit;
    }

    .preOrderForm2413010662 textarea {
        min-height: 100px;
        resize: vertical;
    }

    .preOrderActions2413010662 {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        margin-top: 8px;
    }

    .preOrderButton2413010662 {
        min-height: 52px;
        border: 0;
        border-radius: 12px;
        background: #c90f2f;
        color: #fff;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
    }

    .preOrderButton2413010662:hover {
        background: #a90926;
    }

    .preOrderResetButton2413010662 {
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

    .preOrderResetButton2413010662:hover {
        border-color: #c90f2f;
        background: #fff0f0;
        color: #c90f2f;
    }

    .preOrderReceiptRow2413010662 {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f0dfc8;
    }

    .preOrderReceiptTotal2413010662 {
        margin: 14px 0 6px;
        color: #c90f2f;
        font-size: 20px;
        font-weight: 800;
    }

    .preOrderReceiptNote2413010662 {
        margin: 0;
        color: #75594e;
        font-size: 14px;
        line-height: 1.6;
    }

    .preOrderSuccess2413010662 {
        border-color: #b7ddbe;
        background: #f1fff3;
    }

    .preOrderSuccess2413010662 h2 {
        color: #26733a;
    }

    /* Style yang diterapkan melalui jQuery .addClass() pada #output2413010662 */
    .outputAktif2413010662 {
        display: grid;
        gap: 18px;
        margin-top: 24px;
        padding: 20px;
        border: 2px solid #b7ddbe;
        border-radius: 22px;
        background: #f7fff8;
        box-shadow: 0 12px 30px rgba(38, 115, 58, .1);
    }

    .outputTampil2413010662 {
        animation: fadeInOutput2413010662 220ms ease;
    }

    @keyframes fadeInOutput2413010662 {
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
        .preOrderActions2413010662 {
            grid-template-columns: 1fr;
        }

        .preOrderReceiptRow2413010662 {
            flex-direction: column;
            gap: 4px;
        }
    }

    @media (max-width: 350px) {
        .fotoProfil2413010662 {
            border-radius: 50%;
        }
    }
</style>

<section class="preOrderWrapper2413010662 container-sm" aria-labelledby="preOrderTitle2413010662">
    <section class="preOrderPanel2413010662 card">
        <p class="preOrderEyebrow2413010662">Pre-Order - NIM 2413010662</p>
        <h2 id="preOrderTitle2413010662">Pesan lebih awal</h2>
        <p class="preOrderIntro2413010662">Pilih menu favorit lebih awal agar makanan siap saat kamu tiba.</p>
        <img class="fotoProfil2413010662" src="assets/images/hadezz-store.png" alt="Foto profil 2413010662" width="160" height="160" />

        <form class="preOrderForm2413010662 d-grid gap-3 mt-4" id="form2413010662" name="form2413010662" method="post" action="form_mahasiswa/2413010662.php">
            <label class="form-label" for="nama2413010662">
                Nama Pemesan
                <input class="form-control" id="nama2413010662" name="nama2413010662" type="text" maxlength="100" placeholder="Masukkan nama Anda" required>
            </label>

            <label class="form-label" for="menu2413010662">
                Menu Makanan
                <select class="form-select" id="menu2413010662" name="menu2413010662" required>
                    <option value="">Pilih menu</option>
                    <?php foreach ($menuHarga2413010662 as $namaMenu2413010662 => $harga2413010662): ?>
                        <option value="<?= $namaMenu2413010662 ?>">
                            <?= $namaMenu2413010662 ?> - <?= $rupiah2413010662($harga2413010662) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="form-label" for="jumlah2413010662">
                Jumlah pesanan
                <input class="form-control" id="jumlah2413010662" name="jumlah2413010662" type="number" min="1" max="20" value="1" required>
            </label>

            <label class="form-label" for="tanggal2413010662">
                Tanggal Ambil
                <input class="form-control" id="tanggal2413010662" name="tanggal2413010662" type="date" required>
            </label>

            <label class="form-label" for="catatan2413010662">
                Catatan (Opsional)
                <textarea class="form-control" id="catatan2413010662" name="catatan2413010662" maxlength="200" placeholder="Contoh: tanpa sambal"></textarea>
            </label>

            <div class="preOrderActions2413010662">
                <button class="preOrderButton2413010662 btn btn-danger" id="kirim2413010662" name="kirim2413010662" type="button">
                    Pesan Pre-Order
                </button>
                <button class="preOrderResetButton2413010662 btn btn-outline-secondary" id="hapus2413010662" name="hapus2413010662" type="button">
                    Hapus cetakan struk
                </button>
            </div>
        </form>
    </section>

    <div id="output2413010662" aria-live="polite"></div>
</section>

<script>
    $(document).ready(function () {
        $("#kirim2413010662").click(function () {
            if (!$("#form2413010662")[0].reportValidity()) {
                return;
            }

            $.ajax({
                url: "form_mahasiswa/2413010662.php",
                type: "POST",
                data: $("#form2413010662").serialize(),
                success: function (result) {
                    $("#output2413010662").html(result);
                    $("#output2413010662").addClass("outputAktif2413010662 outputTampil2413010662");
                }
            });
        });

        $("#hapus2413010662").click(function () {
            $("#output2413010662").empty();
            $("#output2413010662").removeClass("outputAktif2413010662 outputTampil2413010662");
        });
    });
</script>