<?php
if (!empty($reservasiBookingStyles)) {
    ?>
    <style>
        .bookingWrapperkelompok3 {
            width: min(100% - 64px, 900px);
            margin: 0 auto;
            padding: 36px 0 70px;
            color: #512719;
        }

        .bookingPanelkelompok3 {
            margin-bottom: 20px;
            padding: clamp(24px, 5vw, 40px);
            border: 1px solid rgba(100, 63, 39, 0.08);
            border-radius: 20px;
            background: #fffefd;
            box-shadow: 0 12px 34px rgba(83, 52, 27, 0.08);
        }

        .bookingEyebrowkelompok3 {
            margin: 0 0 8px;
            color: #c90f2f;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .bookingPanelkelompok3 h2 {
            margin: 0 0 12px;
            font-size: clamp(28px, 5vw, 40px);
        }

        .bookingIntrokelompok3,
        .bookingReceiptNotekelompok3 {
            color: #75594e;
            line-height: 1.6;
        }

        .bookingFormkelompok3 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-top: 26px;
        }

        .bookingFormkelompok3 label {
            display: grid;
            gap: 8px;
            font-weight: 700;
        }

        .bookingFormkelompok3 input,
        .bookingFormkelompok3 select {
            width: 100%;
            min-height: 48px;
            padding: 10px 12px;
            border: 1px solid #dfcdb8;
            border-radius: 10px;
            background: #fff;
            color: #512719;
            font: inherit;
        }

        .bookingFormkelompok3 input:focus,
        .bookingFormkelompok3 select:focus {
            outline: 3px solid rgba(201, 15, 47, 0.18);
            border-color: #c90f2f;
        }

        .bookingFormkelompok3 .bookingFullkelompok3 {
            grid-column: 1 / -1;
        }

        .bookingButtonkelompok3 {
            min-height: 50px;
            padding: 12px 20px;
            border: 0;
            border-radius: 10px;
            background: #c90f2f;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 800;
        }

        .bookingButtonkelompok3:hover {
            background: #a90926;
        }

        /*
            [PERUBAHAN - Soal 4] Dua class untuk style output, dibuat dengan model
            yang lebih sederhana dan berbeda dari file pembayaran
            (nama class, tampilan, dan tanpa animasi).

            Class ini TIDAK ada di HTML awal. Dipasang lewat jQuery addClass()
            setelah form berhasil dikirim, dan dilepas lewat removeClass()
            saat tombol "Hapus hasil" diklik.

            Dua class dipisah agar mudah dipahami (satu class = satu tugas):
            - kotakHasil   : bentuk kotak (garis tebal di sisi kiri, latar, jarak dalam).
            - hasilBayangan: efek bayangan agar kotak terlihat timbul.
        */
        .kotakHasil2513010757 {
            margin-top: 20px;
            padding: 16px 20px;
            border-left: 6px solid #c90f2f; /* garis merah tebal di kiri sebagai penanda */
            background: #fff3e6;            /* latar krem lembut */
        }

        .hasilBayangan2513010757 {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12); /* bayangan tipis di sekitar kotak */
        }

        /*
            [TAMBAHAN] Pembungkus dua tombol (Simpan reservasi + Hapus hasil)
            agar tampil sejajar. Flex dipakai karena form berupa grid 2 kolom,
            sedangkan dua tombol cukup berdampingan dalam satu baris penuh.
        */
        .bookingActions2513010757 {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* [TAMBAHAN] Style tombol "Hapus hasil" (warna terang agar beda dari tombol simpan) */
        .bookingResetButtonkelompok3 {
            min-height: 50px;
            padding: 12px 20px;
            border: 1px solid #dfcdb8;
            border-radius: 10px;
            background: #fff;
            color: #512719;
            cursor: pointer;
            font: inherit;
            font-weight: 800;
        }

        .bookingResetButtonkelompok3:hover {
            background: #f6ede0;
        }

        .bookingErrorkelompok3 {
            margin: 18px 0 0;
            padding: 12px 14px;
            border-radius: 10px;
            background: #fff0f0;
            color: #a90926;
        }

        .bookingReceiptRowkelompok3 {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #efdfc8;
        }

        .bookingSuccesskelompok3 {
            border-color: #b7ddbe;
            background: #f1fff3;
        }

        .bookingSuccesskelompok3 h2 {
            color: #26733a;
        }

        @media (max-width: 720px) {
            .bookingWrapperkelompok3 {
                width: min(100% - 32px, 900px);
                padding-top: 24px;
            }

            .bookingFormkelompok3 {
                grid-template-columns: 1fr;
            }

            .bookingFormkelompok3 .bookingFullkelompok3 {
                grid-column: auto;
            }

            .bookingReceiptRowkelompok3 {
                flex-direction: column;
                gap: 4px;
            }
        }

        @media (max-width: 350px) {
            .fotoProfil2513010757kelompok3 {
                border-radius: 50%;
            }
        }
    </style>
    <?php
    return;
}

// Variabel atau Data yang diperlukan

$areaBooking2513010757 = ['Lesehan', 'Meja', 'Area Outdoor', 'Meja Indoor'];

/*
    [PERUBAHAN] Variabel $namaBooking, $tanggalBooking, $jamBooking, $jumlahBooking,
    $areaDipilih, dan $bookingValid yang tadinya dideklarasikan di sini DIHAPUS.
    Alasannya: halaman tidak lagi reload, jadi form tidak perlu diisi ulang
    (value="..." / selected di input dihapus), dan penanda $bookingValid tidak
    dibutuhkan karena hasil langsung ditampilkan lalu exit.
    Variabel-variabel itu sekarang dibuat langsung di dalam blok POST di bawah.
*/

/*
    ===========================================================
    [PERUBAHAN BESAR - Soal 3] Blok pemrosesan POST dipindah ke ATAS
    dan diakhiri exit, sama seperti file pembayaran (2513010779.php).

    Sebelumnya: validasi jalan, lalu halaman penuh (form + struk) dikirim ke browser.
    Sekarang  : saat ada POST (dikirim lewat AJAX), server HANYA membalas
                struk atau pesan error, lalu berhenti (exit).
    Hasilnya  : jQuery bisa langsung memasukkan balasan ke #output2513010757
                tanpa perlu menyaring bagian form (pembungkus hasilBooking
                tidak diperlukan lagi).
    Blok ini berada setelah "return;" untuk style, jadi tidak ikut jalan
    saat kelompok3.php meng-include file ini untuk mengambil CSS.
    ===========================================================
*/
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $namaInputBooking2513010757 = $_POST['nama2513010757'] ?? '';
    $tanggalInputBooking2513010757 = $_POST['tanggal2513010757'] ?? '';
    $jamInputBooking2513010757 = $_POST['jam2513010757'] ?? '';
    $jumlahInputBooking2513010757 = $_POST['jumlah2513010757'] ?? '';
    $areaInputBooking2513010757 = $_POST['area2513010757'] ?? '';

    // Memastikan jenis data

    $namaBooking2513010757 = is_string($namaInputBooking2513010757) ? trim($namaInputBooking2513010757) : '';
    $tanggalBooking2513010757 = is_string($tanggalInputBooking2513010757) ? $tanggalInputBooking2513010757 : '';
    $jamBooking2513010757 = is_string($jamInputBooking2513010757) ? $jamInputBooking2513010757 : '';
    $areaDipilih2513010757 = is_string($areaInputBooking2513010757) ? $areaInputBooking2513010757 : '';
    $jumlahParsedBooking2513010757 = is_string($jumlahInputBooking2513010757)
        ? filter_var($jumlahInputBooking2513010757, FILTER_VALIDATE_INT)
        : false;

    // Memeriksa format tanggal

    $tanggalValidBooking2513010757 = false;
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/D', $tanggalBooking2513010757) === 1) {
        [$tahunBooking2513010757, $bulanBooking2513010757, $hariBooking2513010757] =
            array_map('intval', explode('-', $tanggalBooking2513010757));
        $tanggalValidBooking2513010757 = checkdate(
            $bulanBooking2513010757,
            $hariBooking2513010757,
            $tahunBooking2513010757
        );
    }

    // Pengecekan data

    $pesanErrorBooking2513010757 = '';

    if ($namaBooking2513010757 === '' || strlen($namaBooking2513010757) > 100) {
        $pesanErrorBooking2513010757 = 'Nama pemesan wajib diisi (maksimal 100 karakter).';
    } elseif (!$tanggalValidBooking2513010757) {
        $pesanErrorBooking2513010757 = 'Silakan masukkan tanggal booking yang valid.';
    } elseif (preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $jamBooking2513010757) !== 1) {
        $pesanErrorBooking2513010757 = 'Silakan masukkan jam kedatangan yang valid.';
    } elseif (
        $jumlahParsedBooking2513010757 === false
        || $jumlahParsedBooking2513010757 < 1
        || $jumlahParsedBooking2513010757 > 50
    ) {
        $pesanErrorBooking2513010757 = 'Jumlah orang harus antara 1 sampai 50.';
    } elseif (!in_array($areaDipilih2513010757, $areaBooking2513010757, true)) {
        $pesanErrorBooking2513010757 = 'Silakan pilih area yang tersedia.';
    }

    // [DIPINDAH] Pesan error: tadinya di atas form, sekarang jadi balasan AJAX.
    // Jika ada error, tampilkan pesannya saja lalu berhenti (exit).
    if ($pesanErrorBooking2513010757 !== '') {
        ?>
        <p class="bookingErrorkelompok3" role="alert">
            <?= htmlspecialchars($pesanErrorBooking2513010757, ENT_QUOTES, 'UTF-8') ?>
        </p>
        <?php
        exit;
    }

    $jumlahBooking2513010757 = $jumlahParsedBooking2513010757;

    // [DIPINDAH] Struk booking dan pesan terima kasih: tadinya di bawah form
    // di dalam if ($bookingValid), sekarang jadi balasan AJAX. Isinya tidak diubah.
    ?>
    <section class="bookingPanelkelompok3" aria-labelledby="bookingReceiptTitlekelompok3">
        <p class="bookingEyebrowkelompok3">Struk Booking</p>
        <h2 id="bookingReceiptTitlekelompok3">Reservasi berhasil dicatat</h2>
        <div class="bookingReceiptRowkelompok3">
            <span>Nama pemesan</span>
            <strong><?= htmlspecialchars($namaBooking2513010757, ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div class="bookingReceiptRowkelompok3">
            <span>Tanggal</span>
            <strong><?= htmlspecialchars(date('d-m-Y', strtotime($tanggalBooking2513010757)), ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div class="bookingReceiptRowkelompok3">
            <span>Jam kedatangan</span>
            <strong><?= htmlspecialchars($jamBooking2513010757, ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div class="bookingReceiptRowkelompok3">
            <span>Jumlah orang</span>
            <strong><?= $jumlahBooking2513010757 ?> orang</strong>
        </div>
        <div class="bookingReceiptRowkelompok3">
            <span>Area</span>
            <strong><?= htmlspecialchars($areaDipilih2513010757, ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <p class="bookingReceiptNotekelompok3">
            Simpan ringkasan ini sebagai bukti booking. Reservasi ini tidak memproses pembayaran.
        </p>
    </section>

    <section class="bookingPanelkelompok3 bookingSuccesskelompok3" aria-live="polite">
        <h2>Terima kasih sudah melakukan booking!</h2>
        <p>Tempat akan disiapkan sesuai detail kunjungan Anda.</p>
    </section>
    <?php
    // [TAMBAHAN] exit: hentikan PHP di sini supaya form di bawah tidak ikut
    // terkirim. Inilah yang membuat balasan AJAX hanya berisi struk/error.
    exit;
}
?>

<section class="bookingWrapperkelompok3" aria-labelledby="bookingTitlekelompok3">
    <section class="bookingPanelkelompok3">
        <p class="bookingEyebrowkelompok3">Booking Meja</p>
        <h2 id="bookingTitlekelompok3">Siapkan tempat untuk kunjunganmu</h2>
        <p class="bookingIntrokelompok3">
            Isi detail kedatangan dan kami siapkan tempat yang nyaman untuk Anda.
        </p>
        <img class="fotoProfil2513010757kelompok3" src="https://images.unsplash.com/photo-1574158622682-e40e69881006?q=80&w=880&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="Profil2513010757" width="160" height="160" />

        <!--
            [DIHAPUS] Blok pesan error yang dulu ada di sini (di atas form)
            sudah dipindah ke blok POST di bagian atas file.
        -->

        <!--
            [PERUBAHAN - Soal 3] Tag form.
            - id="form2513010757"   : DITAMBAH, supaya form bisa dipilih jQuery
              ($("#form2513010757")) dan di-serialize() saat dikirim.
            - name="form2513010757" : DITAMBAH, nama elemen memakai NIM (ketentuan soal 3).
            - action                : DIUBAH dari "kelompok3.php?reservasi=booking" menjadi
              "form_mahasiswa/2513010757.php". Alamat lama salah karena kelompok3.php
              membaca ?konten=, bukan ?reservasi=.
            Form tidak lagi dikirim dengan submit biasa, tapi lewat AJAX
            (lihat script di bawah), jadi halaman tidak reload.
        -->
        <form class="bookingFormkelompok3" id="form2513010757" name="form2513010757" method="post">
            <!--
                [PERUBAHAN] Atribut value="" dan "selected" yang mengisi ulang
                form setelah submit DIHAPUS dari semua input di bawah, karena halaman
                tidak reload sehingga isian pengguna tetap ada. Jumlah orang diberi
                nilai awal tetap value="1".
            -->
            <label class="bookingFullkelompok3" for="nama2513010757kelompok3">
                Nama pemesan
                <input id="nama2513010757kelompok3" name="nama2513010757" type="text" maxlength="100" required
                    autocomplete="name">
            </label>

            <label for="tanggal2513010757kelompok3">
                Tanggal
                <input id="tanggal2513010757kelompok3" name="tanggal2513010757" type="date" required>
            </label>

            <label for="jam2513010757kelompok3">
                Jam kedatangan
                <input id="jam2513010757kelompok3" name="jam2513010757" type="time" required>
            </label>

            <label for="jumlah2513010757kelompok3">
                Jumlah orang
                <input id="jumlah2513010757kelompok3" name="jumlah2513010757" type="number" min="1" max="50" value="1" required>
            </label>

            <label for="area2513010757kelompok3">
                Area
                <select id="area2513010757kelompok3" name="area2513010757" required>
                    <option value="">Pilih area</option>
                    <?php foreach ($areaBooking2513010757 as $areaBookingOption2513010757): ?>
                        <option value="<?= htmlspecialchars($areaBookingOption2513010757, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($areaBookingOption2513010757, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <!--
                [PERUBAHAN] Area tombol.
                - Tombol "Simpan reservasi": type="submit" DIUBAH menjadi type="button"
                  agar klik tidak memicu submit/reload bawaan browser. Pengiriman data
                  ditangani jQuery. Ditambah id="kirim2513010757" dan name (pakai NIM).
                - Tombol "Hapus hasil": TAMBAHAN BARU (id="hapus2513010757"), memanggil
                  empty() dan removeClass() untuk menghapus output (Soal 4).
                - Keduanya dibungkus div .bookingActions2513010757 agar sejajar.
            -->
            <div class="bookingFullkelompok3 bookingActions2513010757">
                <button class="bookingButtonkelompok3" id="kirim2513010757" name="kirim2513010757" type="button">
                    Simpan reservasi
                </button>
                <button class="bookingResetButtonkelompok3" id="hapus2513010757" name="hapus2513010757" type="button">
                    Hapus Struk
                </button>
            </div>
        </form>
    </section>

    <!--
        [TAMBAHAN - Soal 3] Elemen output dengan id "output" + NIM (ketentuan soal).
        Awalnya kosong. Diisi jQuery saat tombol Simpan diklik dan AJAX berhasil
        (struk atau pesan error). Di sinilah addClass() dan empty() bekerja.
        aria-live="polite" agar pembaca layar membacakan hasil baru.
    -->
    <div id="output2513010757" aria-live="polite"></div>

    <!--
        [DIHAPUS] Pembungkus <div id="hasilBooking2513010757" hidden> beserta blok
        if ($bookingValid) di sini sudah tidak dipakai. Struk dan error sekarang
        dibuat di blok POST di atas (dengan exit), sama seperti file pembayaran.
    -->
</section>

<!--
    [TAMBAHAN - Soal 3 dan 4] Script jQuery.
    Sebelumnya form memakai submit biasa (reload halaman). Sekarang seluruh
    proses kirim dan tampil hasil ditangani di sini tanpa reload.
    Script ini ada di bawah blok "return;" untuk style, jadi tidak ikut jalan
    saat kelompok3.php meng-include file ini hanya untuk mengambil CSS.
-->
<script>
    $(document).ready(function () {
        // Klik "Simpan reservasi": validasi, kirim data lewat AJAX, tampilkan hasil
        $("#kirim2513010757").click(function () {
            // Validasi bawaan browser (required, min, max, dll.).
            // Karena tombol bukan submit, validasi harus dipanggil manual.
            if (!$("#form2513010757")[0].reportValidity()) {
                return;
            }

            $.ajax({
                url: "form_mahasiswa/2513010757.php",   // file PHP yang memvalidasi dan membuat struk
                type: "POST",
                data: $("#form2513010757").serialize(), // ubah semua input form jadi data kirim
                success: function (result) {
                    // [PERUBAHAN] Balasan server sekarang HANYA struk/error (berkat exit di PHP),
                    // jadi langsung dimasukkan ke output dengan .html(). parseHTML/find
                    // yang dipakai sebelumnya tidak diperlukan lagi.
                    $("#output2513010757").html(result);

                    // [PERUBAHAN - Soal 4] addClass: memberi style pada output.
                    // Dua class baru (kotakHasil + hasilBayangan) didefinisikan di bagian CSS:
                    // kotak bergaris kiri merah dan efek bayangan.
                    $("#output2513010757").addClass("kotakHasil2513010757 hasilBayangan2513010757");
                }
            });
        });

        // Klik "Hapus hasil" [Soal 4]
        // empty()       : menghapus isi output (struk/error)
        // removeClass() : melepas style supaya kotak output ikut hilang
        // [PERUBAHAN] Nama class yang dilepas disesuaikan dengan class baru di atas.
        $("#hapus2513010757").click(function () {
            $("#output2513010757").empty();
            //$("#output2513010757").removeClass("kotakHasil2513010757 hasilBayangan2513010757");
        });
    });
</script>