<?php
    $idBarang   = isset($_GET['id_barang']) ? (int)$_GET['id_barang'] : 0;
    $namaBarang = isset($_GET['nama_barang']) ? trim($_GET['nama_barang']) : 'Barang';
    $harga      = isset($_GET['harga']) ? max(0, (int)$_GET['harga']) : 0;
    $jumlah     = isset($_GET['jumlah']) ? max(1, (int)$_GET['jumlah']) : 1;
    $jumlahHari = isset($_GET['jumlah_hari']) ? max(1, (int)$_GET['jumlah_hari']) : 1;

    
    $subtotal   = $harga * $jumlah * $jumlahHari;
    $diskon     = 0;
    $totalBayar = max(0, $subtotal - $diskon);

    function rupiah($angka) {
        return "Rp " . number_format((int)$angka, 0, ',', '.');
    }
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tagihan & Billing</title>
    <link rel="stylesheet" href="../css/pembayaran.css">
</head>
<body>

<div class="kotak">
    <h3>Tagihan & Billing</h3>
    <p class="sub">Detail kompensasi sewa dan syarat serah terima</p>

    <div class="baris judul">
        <p class="kolom1">Komponen Perhitungan</p>
        <p class="kolom2">Unit</p>
        <p class="kolom3">Subtotal</p>
    </div>

    <div class="baris">
        <div class="kolom1">
            <p class="tebal">Biaya Sewa (<?= htmlspecialchars($namaBarang, ENT_QUOTES, 'UTF-8') ?>)</p>
            <p class="kecil"><?= $jumlahHari ?> hari &times; <?= rupiah($harga) ?> &times; <?= $jumlah ?> Unit</p>
        </div>
        <p class="kolom2 tebal"><?= $jumlah ?></p>
        <p class="kolom3 tebal"><?= rupiah($subtotal) ?></p>
    </div>

    <div class="baris">
        <p class="kolom1 tebal">Voucher Diskon</p>
        <p class="kolom2">-</p>
        <p class="kolom3 tebal hijau"><?= rupiah($diskon) ?></p>
    </div>

    <div class="total-box">
        <p class="tebal">Subtotal Tagihan</p>
        <p class="tebal"><?= rupiah($totalBayar) ?></p>
    </div>

    <form method="POST" action="../service/proses_pinjam.php">
        <input type="hidden" name="id_barang" value="<?= (int)$idBarang ?>">
        <input type="hidden" name="jumlah" value="<?= (int)$jumlah ?>">
        <input type="hidden" name="jumlah_hari" value="<?= (int)$jumlahHari ?>">

        <div class="metode">
            <label class="pilihan">
                <input type="radio" name="bayar" value="Tunai" checked>
                Bayar Tunai di Lokasi
            </label>
            <label class="pilihan">
                <input type="radio" name="bayar" value="Transfer / QRIS">
                Transfer / QRIS
            </label>
        </div>

        <div class="tombol">
            <button type="submit" class="btn-hitam">Ajukan Peminjaman</button>
            <a href="katalog.php" class="btn-putih">batal</a>
        </div>
    </form>
</div>

</body>
</html>