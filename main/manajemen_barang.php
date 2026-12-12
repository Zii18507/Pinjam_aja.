<?php
  include "../service/database.php";

  $sqlTotal = "SELECT COUNT(*) AS total_inventaris FROM barang";

  $resTotal = $db->query($sqlTotal);
  $rowTotal = $resTotal ? $resTotal->fetch_assoc() : ['total_inventaris' => 0];
  $totalInventaris = (int) ($rowTotal['total_inventaris'] ?? 0);


  $sql = "SELECT * FROM barang ORDER BY id DESC";
  $result = $db->query($sql);

  if (isset($_POST["update"])) {
    $id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;

    $stmtLama = $db->prepare("SELECT * FROM barang WHERE id = ?");
    $stmtLama->bind_param("i", $id);
    $stmtLama->execute();
    $barangLama = $stmtLama->get_result()->fetch_assoc();
    $stmtLama->close();

    if (!$barangLama) {
        header("Location: manajemen_barang.php");
        exit;
    }

    $nama_barang = trim($_POST["nama_barang"]);
    $kategori    = trim($_POST["kategori"]);
    $harga       = (int) $_POST["harga"];
    $stok        = (int) $_POST["stok"];
    $deskripsi   = trim($_POST["deskripsi"]);
    $foto_barang = $barangLama["foto_barang"];

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen</title>
    <link rel="stylesheet" href="../css/manajemen barang.css">
</head>    
</body>

  <?php include "../atribut/header.php" ?>

<main class="isi">

  <div class="kepala-isi">
    <div>
      <h1 class="judul-utama">Manajemen Inventaris Barang</h1>
      <p class="keterangan">Kelola ketersediaan fisik, tambah barang baru, Penyesuaian harga<br>acuan dan stok</p>
    </div>
    <a href="upload.php">
      <button type="submit" class="tombol-tambah">+ Tambah Barang</button>
    </a>
  </div>

  <hr class="pembatas">

  <div class="baris-cari">
    <div class="kotak-cari ">
      <div class="kolom-cari">
        <img class="ikon-cari" src="../assets/search-icon 1.png">
        <input type="search" class="cari" placeholder="Cari nama barang">
      </div>
      
    </div>

    <div class="ringkasan">
      <div class="inventaris">
        <p class="total">Total inventaris: </p><b class="total-qty"><?php echo $totalInventaris; ?></b>
      </div>
      <div class="inventaris">
        <p class="dipinjam">Dipinjam: </p><b class="total-qty hijau">-</b>
      </div>
    </div>
  </div>

  <div class="tabel-barang">
    <div class="kepala-tabel">
      <div>Foto &<br>Nama barang</div>
      <div class="Hkategori">Kategori</div>
      <div class="Hharga">Harga / hari</div>
      <div class="Hstok">Stok</div>
      <div class="Hstatus">Status</div>
      <div class="Haksi"></div>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="baris">
        <div class="foto-dan-nama">
          <div class="foto-barang">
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
      <img src="<?php echo htmlspecialchars($fotoSrc, ENT_QUOTES, 'UTF-8'); ?>"
           alt="<?php echo htmlspecialchars($row['nama_barang'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
           style="width: 80px; height: 50px; object-fit: cover; border-radius: 6px;">
          </div>
          <div class="nama-barang"><?php echo htmlspecialchars($row['nama_barang']); ?></div>
        </div>

        <div class="kategori"><?php echo htmlspecialchars($row['kategori']); ?></div>
        <div class="harga">Rp <?php echo number_format((int)$row['harga'], 0, ',', '.'); ?></div>
        <div class="stok"><?php echo (int)$row['stok']; ?></div>

        <?php $aktif = (int)$row['stok'] > 0; ?>
        <div class="status <?php echo $aktif ? 'status-aktif' : 'status-nonaktif'; ?>">
          <?php echo $aktif ? 'Aktif' : 'nonaktif'; ?>
        </div>

        <div class="aksi">
          <a href="../service/hapus_barang.php?id=<?php echo $row['id']; ?>" class="tombol-hapus" onclick="return confirm('Yakin hapus barang ini?')">Hapus</a>
          <span> / </span>
          <a href="#"
   class="tombol-edit"
   data-id="<?php echo htmlspecialchars($row['id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
   data-nama="<?php echo htmlspecialchars($row['nama_barang'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
   data-kategori="<?php echo htmlspecialchars($row['kategori'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
   data-harga="<?php echo htmlspecialchars($row['harga'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
   data-stok="<?php echo htmlspecialchars($row['stok'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
   data-deskripsi="<?php echo htmlspecialchars($row['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
   data-foto="<?php echo htmlspecialchars($row['foto_barang'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">Edit</a>
        </div>
      </div>
    <?php endwhile; ?>
    <?php else: ?>
      <div class="baris">
        <div>Belum ada data barang.</div>
      </div>
    <?php endif; ?>

  </div>

</main>

<div id="modal-edit" class="modal-overlay" style="display: none;">
  <div class="edit-popup">
    <h2>Edit</h2>
    <hr>

    <form action="edit_barang.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" id="edit-id">

      <div class="edit-grid-2">
        <div class="edit-field">
          <label for="edit-nama">Nama Barang</label>
          <input type="text" name="nama_barang" id="edit-nama" class="edit-input" required>
        </div>

        <div class="edit-field">
          <label for="edit-kategori">Kategori</label>
          <input type="text" name="kategori" id="edit-kategori" class="edit-input" required>
        </div>
      </div>

      <div class="edit-grid-2">
        <div class="edit-field">
          <label for="edit-harga">Harga /hari</label>
          <input type="number" name="harga" id="edit-harga" class="edit-input" min="0" required>
        </div>

        <div class="edit-field">
          <label for="edit-stok">Stok</label>
          <input type="number" name="stok" id="edit-stok" class="edit-input" min="0" required>
        </div>
      </div>

      <div class="edit-grid-2 edit-grid-bawah">
        <div class="edit-field">
          <label for="edit-deskripsi">Deskripsi Teknis &amp; Kelengkapan Fisik</label>
          <textarea name="deskripsi" id="edit-deskripsi" class="edit-textarea" rows="5"></textarea>
        </div>

        <div class="too">
          <label>Upload Foto barang</label>
          <div class="upload-group">
            <label for="item-photo" class="upload-box" id="upload-box">
              <input type="file" id="item-photo" accept="image/png, image/jpeg, image/webp, image/jfif"
                class="upload-input" name="foto_barang" hidden/>
                <div id="upload-placeholder" style="display: flex; flex-direction: column; align-items: center; justify-content: center">
                  <img class="upload-icon" src="../assets/Vector.png">
                  <span class="upload-title">Drag &amp; Drop image or Click to Upload</span>
                  <span class="upload-hint">Supported: JPG, PNG, WEBP.</span>
                </div>
                <img id="preview-foto" alt="Preview foto barang" style="display: none; width: 100%; height: 100%; object-fit: cover; border-radius: 8px;" />
            </label>
          </div>
        </div>
      </div>

      <div class="edit-aksi-bawah">
        <button type="submit" name="update" class="btn-simpan">Simpan</button>
        <button type="button" id="batal-modal-edit" class="btn-batal">Batal</button>
      </div>
    </form>
  </div>
</div>

<script src="../js/edit.js"></script>
<script src="../js/uploadFoto_preview.js"></script>
<script src="../js/sercing.js"></script>

</body>
</html> 