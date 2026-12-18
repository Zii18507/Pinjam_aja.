<?php
  require_once __DIR__ . '/../service/database.php';

  $queryPinjam = "
      SELECT
          bd.id,
          bd.jumlah,
          bd.jumlah_hari,
          bd.tgl_dipinjam,
          b.nama_barang AS nama_barang
      FROM barang_dipinjam bd
      LEFT JOIN barang b ON bd.id_barang = b.id
      WHERE bd.status = 'Dipinjam'
      ORDER BY bd.id DESC
  ";
  $resPinjam = mysqli_query($db, $queryPinjam);
  $daftarPinjam = [];
  if ($resPinjam) {
      while ($row = mysqli_fetch_assoc($resPinjam)) {
          $daftarPinjam[] = $row;
      }
  }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian</title>
    <link rel="stylesheet" href="../css/Pengembalian.css">
</head>
<body>
    
    <?php include "../atribut/header.php" ?>
    

<main class="isi">
  <h1 class="judul-utama">Formulir Pengajuan Pengembalian</h1>
  <p class="keterangan">Konfirmasi kondisi fisik dan kelengkapan aksesoris sebelum mendatangi admin.</p>

  <hr class="pembatas">
  <form method="POST" action="../service/proses_kembali.php" enctype="multipart/form-data">
    <label class="judul-pilih">Pilih Barang yang Dikembalikan</label>
    <div class="kotak-pilih">
      <select name="id_pinjam" class="pilihan-barang" required>
        <?php if (!empty($daftarPinjam)): ?>
            <?php foreach ($daftarPinjam as $item): ?>
                <?php
                    $nama = !empty($item['nama_barang']) ? $item['nama_barang'] : ('Barang #' . $item['id']);
                    $label = $nama . ' (' . (int)$item['jumlah'] . ' unit) - ' . (int)$item['jumlah_hari'] . ' hari';
                ?>
                <option value="<?= (int)$item['id'] ?>">
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        <?php else: ?>
            <option value="" disabled selected>Tidak ada barang dengan status Dipinjam</option>
        <?php endif; ?>
      </select>
    </div>

    <hr class="pembatas">

    <h2 class="judul-cek">Cara Pengembalian</h2>

    <div class="metode">
        <label class="pilihan">
          <input type="radio" name="brng" value="Dijemput" checked>  Barang di jemput</label>
        <label class="pilihan">
          <input type="radio" name="brng" value="Diantar">  Barang di antarkan</label>
    </div>


    <h2 class="judul-foto">Foto Kondisi Barang</h2>

    <div class="too">
          <div class="upload-group">
            <label for="item-photo" class="upload-box" id="upload-box">
              <input type="file" id="item-photo" accept="image/png, image/jpeg, image/webp, image/jfif"
                class="upload-input" name="foto_barang" hidden/>
                <div id="upload-placeholder" style="display: flex; flex-direction: column; align-items: center; justify-content: center">
                  <span class="upload-icon"><img src="../assets/Vector.png"></span>
                  <span class="upload-title">Drag &amp; Drop image or Click to Upload</span>
                  <span class="upload-hint">Supported: JPG, PNG, WEBP, JFIF.</span>
                </div>
                <img id="preview-foto" alt="Preview foto barang" style="display: none; width: 100%; height: 100%; object-fit: cover; border-radius: 8px;" />
            </label>
          </div>
        </div>

    <button type="submit" class="tombol-ajukan">➤ &nbsp; Ajukan Pengembalian</button>
  </form>
</main>

<script src="../js/uploadFoto_preview.js"></script>

</body>
</html>