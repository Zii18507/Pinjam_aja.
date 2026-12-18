<?php
require_once __DIR__ . '/../service/database.php';

$mode       = $_GET['mode'] ?? 'pinjam';
$idPinjam   = isset($_GET['id_pinjam']) ? (int)$_GET['id_pinjam'] : 0;
$tambahHari = isset($_GET['tambah_hari']) ? max(1, (int)$_GET['tambah_hari']) : 1;

$idBarang   = isset($_GET['id_barang']) ? (int)$_GET['id_barang'] : 0;
$namaBarang = isset($_GET['nama_barang']) ? trim($_GET['nama_barang']) : 'Barang';
$harga      = isset($_GET['harga']) ? max(0, (int)$_GET['harga']) : 0;
$jumlah     = isset($_GET['jumlah']) ? max(1, (int)$_GET['jumlah']) : 1;
$jumlahHari = isset($_GET['jumlah_hari']) ? max(1, (int)$_GET['jumlah_hari']) : 1;

if ($mode === 'perpanjang' && $idPinjam > 0 && isset($db) && $db) {
    $jumlahHari = $tambahHari;

    // Ambil data pinjaman & harga barang dari DB (sesuaikan nama kolom jika di tabelmu beda)
    $sql = "SELECT p.id_barang, p.jumlah, b.*
        FROM barang_dipinjam p
        LEFT JOIN barang b ON b.id = p.id_barang
        WHERE p.id = ? LIMIT 1";
    if ($stmt = $db->prepare($sql)) {
        $stmt->bind_param("i", $idPinjam);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row) {
            $idBarang   = (int)($row['id_barang'] ?? 0);
            $jumlah     = max(1, (int)($row['jumlah'] ?? 1));
            $namaBarang = $row['nama_barang'] ?: $namaBarang;
            $harga = max(0, (int)($row['harga_sewa'] ?? $row['harga'] ?? $row['harga_per_hari'] ?? 0));
        }
    }
}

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

    <?php $actionForm = ($mode === 'perpanjang') ? '../service/proses_perpanjangan.php' : '../service/proses_pinjam.php'; ?>
    <form method="POST" action="<?= htmlspecialchars($actionForm, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="id_barang" value="<?= (int)$idBarang ?>">
        <input type="hidden" name="jumlah" value="<?= (int)$jumlah ?>">
        <input type="hidden" name="jumlah_hari" value="<?= (int)$jumlahHari ?>">
        <?php if ($mode === 'perpanjang'): ?>
            <input type="hidden" name="id_pinjam" value="<?= (int)$idPinjam ?>">
            <input type="hidden" name="tambah_hari" value="<?= (int)$tambahHari ?>">
        <?php endif; ?>
        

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