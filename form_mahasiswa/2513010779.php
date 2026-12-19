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
    $nama2513010779 = $_POST['nama2513010779'];
    $menuDipilih2513010779 = $_POST['menu2513010779'];
    $jumlah2513010779 = (int) $_POST['jumlah2513010779'];
    $meja2513010779 = (int) $_POST['meja2513010779'];
    $metode2513010779 = $_POST['metode2513010779'];
    $catatan2513010779 = $_POST['catatan2513010779'] ?? '';

    $hargaSatuan2513010779 = $menuHarga2513010779[$menuDipilih2513010779];
    $total2513010779 = $hargaSatuan2513010779 * $jumlah2513010779;
    ?>
    <section class="pembayaranPanelkelompok3 card" aria-labelledby="strukTitle2513010779">
        <p class="pembayaranEyebrowkelompok3">Struk Pesanan</p>
        <h2 id="strukTitle2513010779">Ringkasan pembayaran</h2>
        <div class="pembayaranReceiptRowkelompok3">
            <span>Nama Pemesan</span>
            <strong><?= htmlspecialchars($nama2513010779, ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div class="pembayaranReceiptRowkelompok3">
            <span>Menu</span>
            <strong><?= htmlspecialchars($menuDipilih2513010779, ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div class="pembayaranReceiptRowkelompok3">
            <span>Harga Satuan</span>
            <strong><?= $rupiah2513010779($hargaSatuan2513010779) ?></strong>
        </div>
        <div class="pembayaranReceiptRowkelompok3">
            <span>Jumlah Porsi</span>
            <strong><?= $jumlah2513010779 ?></strong>
        </div>
        <div class="pembayaranReceiptRowkelompok3">
            <span>Nomor Meja</span>
            <strong>Meja <?= $meja2513010779 ?></strong>
        </div>
        <div class="pembayaranReceiptRowkelompok3">
            <span>Metode Pembayaran</span>
            <strong><?= htmlspecialchars($metode2513010779, ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <?php if ($catatan2513010779 !== ''): ?>
            <div class="pembayaranReceiptRowkelompok3">
                <span>Catatan</span>
                <strong><?= htmlspecialchars($catatan2513010779, ENT_QUOTES, 'UTF-8') ?></strong>
            </div>
        <?php endif; ?>
        <p class="pembayaranReceiptTotalkelompok3">Total: <?= $rupiah2513010779($total2513010779) ?></p>
        <p class="pembayaranReceiptNotekelompok3">Ini adalah simulasi pembayaran untuk pesanan Anda.</p>
    </section>

    <section class="pembayaranPanelkelompok3 pembayaranSuccesskelompok3 card">
        <h2>Pembayaran berhasil dicatat!</h2>
        <p>Terima kasih, <?= htmlspecialchars($nama2513010779, ENT_QUOTES, 'UTF-8') ?>. Pesanan Anda untuk Meja <?= $meja2513010779 ?> sudah tercatat.</p>
    </section>
    <?php
    exit;
}
?>
<section class="pembayaranWrapperkelompok3 container-sm" aria-labelledby="pembayaranTitlekelompok3">
    <section class="pembayaranPanelkelompok3 card">
        <p class="pembayaranEyebrowkelompok3">Pembayaran — NIM 2513010779</p>
        <h2 id="pembayaranTitlekelompok3">Pesan menu favorit</h2>
        <p class="pembayaranIntrokelompok3">Isi data pesanan untuk melihat ringkasan dan total pembayaran.</p>
        <img class="fotoProfil2513010779kelompok3" src="https://media1.tenor.com/m/YPs5Kl8GOu8AAAAd/curren-chan-uma-musume.gif" alt="GIF profil sementara Curren-chan" width="160" height="160" />

        <form class="pembayaranFormkelompok3 d-grid gap-3 mt-4" id="form2513010779" name="form2513010779" method="post" action="form_mahasiswa/2513010779.php">
            <label class="form-label" for="nama2513010779">
                Nama Pemesan
                <input class="form-control" id="nama2513010779" name="nama2513010779" type="text" maxlength="100" placeholder="Masukkan nama Anda" required>
            </label>

            <label class="form-label" for="menu2513010779">
                Menu Makanan
                <select class="form-select" id="menu2513010779" name="menu2513010779" required>
                    <option value="">Pilih menu</option>
                    <?php foreach ($menuHarga2513010779 as $namaMenu2513010779 => $harga2513010779): ?>
                        <option value="<?= htmlspecialchars($namaMenu2513010779, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($namaMenu2513010779, ENT_QUOTES, 'UTF-8') ?> — <?= $rupiah2513010779($harga2513010779) ?>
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
                        <option value="<?= htmlspecialchars($metodeItem2513010779, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($metodeItem2513010779, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="form-label" for="catatan2513010779">
                Catatan Pesanan (Opsional)
                <textarea class="form-control" id="catatan2513010779" name="catatan2513010779" maxlength="200" placeholder="Contoh: sambal dipisah, tidak pedas"></textarea>
            </label>

            <div class="pembayaranActions2513010779">
                <button class="pembayaranButtonkelompok3 btn btn-danger" id="kirim2513010779" name="kirim2513010779" type="submit">
                    Bayar dan tampilkan struk
                </button>
                <button class="pembayaranResetButtonkelompok3 btn btn-outline-secondary" id="hapus2513010779" name="hapus2513010779" type="button">
                    Hapus hasil
                </button>
            </div>
        </form>
    </section>

    <div id="output2513010779" aria-live="polite"></div>
</section>

<script>
    $(function () {
        $('#form2513010779').off('submit').on('submit', function (e) {
            e.preventDefault();

            $.post('form_mahasiswa/2513010779.php', $(this).serialize(), function (hasil) {
                $('#output2513010779')
                    .empty()
                    .html(hasil)
                    .addClass('outputAktif2513010779 outputTampil2513010779');
            });
        });

        $('#hapus2513010779').off('click').on('click', function () {
            $('#output2513010779')
                .empty()
                .removeClass('outputAktif2513010779 outputTampil2513010779');
        });
    });
</script>
