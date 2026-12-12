<?php
    include "../service/database.php";

    $query = "SELECT * FROM barang ORDER BY id DESC";
    $result = $db->query($query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Aja</title>
    <link rel="stylesheet" href="../css/katalog.css">
</head>
<body>

    <?php include "../atribut/header.php" ?>

    <div class="search-box">
        <div class="search-dalam">
            <img src="../assets/search-icon 1.png" class="icon-search" alt="Cari">
            <input class="sercing" type="text" placeholder="Cari nama barang">
        </div>
    </div>

    <div class="produk-grid">
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <div class="gambar-produk">
                    <img src="../uploads/<?= htmlspecialchars($row['foto_barang'] ?? '') ?>" alt="<?= htmlspecialchars($row['nama_barang'] ?? '') ?>">
                </div>

                <div class="info">
                    <div class="stok">stok: <?= htmlspecialchars($row['stok'] ?? '') ?> Unit</div>
                    <div class="nama-barang"><?= htmlspecialchars($row['nama_barang'] ?? '') ?></div>
                    <div class="deskripsi"><?= htmlspecialchars($row['deskripsi'] ?? '') ?></div>
                </div>

                <?php
                $fotoRaw = trim($row['foto_barang'] ?? '');
                if ($fotoRaw === '') {
                    $fotoSrc = '../assets/Vector.png';
                } elseif (strpos($fotoRaw, '../') === 0 || strpos($fotoRaw, 'http') === 0) {
                    $fotoSrc = $fotoRaw;
                } elseif (strpos($fotoRaw, 'uploads/') === 0) {
                    $fotoSrc = '../' . $fotoRaw;
                } else {
                    $fotoSrc = '../uploads/' . $fotoRaw;
                }
                ?>

                <button
                    type="button"
                    class="btn-pinjam btn-buka-popup"
                    data-id="<?= (int)($row['id'] ?? 0) ?>"
                    data-nama="<?= htmlspecialchars($row['nama_barang'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    data-stok="<?= (int)($row['stok'] ?? 0) ?>"
                    data-harga="<?= (int)($row['harga'] ?? 0) ?>"
                    data-foto="<?= htmlspecialchars($fotoSrc, ENT_QUOTES, 'UTF-8') ?>"
                >
                    Lihat Detail &amp; Pinjam &gt;
                </button>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Belum ada barang yang tersedia.</p>
    <?php endif; ?>
</div>


<div id="popupPinjam" class="popup" aria-hidden="true">
    <div class="popup-kotak">
        <div class="popup-header">
            <div>
                <h2 id="popupJudul">Formulir Pengajuan Peminjaman</h2>
                <p id="popupSubjudul">Lengkapi parameter durasi dan alasan peminjaman barang</p>
            </div>
            <button type="button" id="tutupPopup" class="popup-close" aria-label="Tutup">&times;</button>
        </div>

        <form id="formPinjam" method="GET" action="pembayaran.php" class="popup-body">
            <input type="hidden" name="id_barang" id="popupIdBarang">
            <input type="hidden" name="nama_barang" id="popupInputNama">
            <input type="hidden" name="harga" id="popupInputHarga">

            <div class="popup-kiri">
                <img id="popupFoto" src="" alt="Foto barang">
                <p id="popupNamaBarang" class="popup-nama"></p>
                <small id="popupStokInfo"></small>
                <small id="popupHargaInfo" class="popup-harga"></small>
            </div>

            <div class="popup-kanan">
                <div class="field-group">
                    <label for="jumlahBarang">Jumlah Barang Diperlukan</label>
                    <input type="number" id="jumlahBarang" name="jumlah" min="1" value="1" required>
                </div>

                <div class="field-group">
                    <label for="jumlahHari">Jumlah hari peminjaman</label>
                    <input type="number" id="jumlahHari" name="jumlah_hari" min="1" value="1" required>
                </div>

                <div class="popup-total">
                    <span>Perkiraan Total Harga:</span>
                    <strong id="popupTotalHarga">Rp 0</strong>
                </div>

                <button type="submit" class="btn-ajukan">Ajukan Pembayaran &rarr;</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/sercing.js"></script>
<script src="../js/pengajuan.js"></script>

</body>
</html>