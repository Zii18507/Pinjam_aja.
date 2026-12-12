<?php
include "../service/database.php";

if (isset($_POST["simpan"])) {
    $nama_barang = $_POST["nama-barang"];
    $harga       = $_POST["harga"];
    $kategori    = $_POST["kategori"];
    $stok        = $_POST["stok"];
    $deskripsi   = $_POST["deskripsi"];
    $foto_barang = $_FILES["foto_barang"];

    if (isset($_FILES["foto_barang"]) && $_FILES["foto_barang"]["error"] === UPLOAD_ERR_OK) {
        $folderUpload = __DIR__ . "/../uploads/";

        if (!is_dir($folderUpload)) {
            mkdir($folderUpload, 0777, true);
        }

        $ekstensi = strtolower(pathinfo($_FILES["foto_barang"]["name"], PATHINFO_EXTENSION));
        $boleh = ["jpg", "jpeg", "png", "webp", "jfif"];

        if (!in_array($ekstensi, $boleh)) {
            echo "Format gambar harus JPG, JPEG, PNG, WEBP, atau JFIF.";
            exit;
        }

        $foto_barang = time() . "_" . uniqid() . "." . $ekstensi;
        $foto_db = "../uploads/" . $foto_barang;
        $tujuanFile = $folderUpload . $foto_barang;

        if (!move_uploaded_file($_FILES["foto_barang"]["tmp_name"], $tujuanFile)) {
            echo "Gagal memindahkan file gambar.";
            exit;
        }
        } else {
            echo "Foto barang belum dipilih atau gagal diupload.";
            exit;
        }

    $sql = "INSERT INTO barang (nama_barang, kategori, harga, stok, deskripsi, foto_barang)
            VALUES ('$nama_barang', '$kategori', '$harga', '$stok', '$deskripsi', '$foto_db')";

    if ($db->query($sql)) {
        header("Location: manajemen_barang.php");
        exit;
    } else {
        echo "error";
    }
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>upload</title>
  <link rel="stylesheet" href="../css/upload.css">
</head>

<body>

  <?php include "../atribut/header.php" ?>
  

  <form action="upload.php" method="POST" enctype="multipart/form-data">
    <div class="awal">
      <div>
        <div>
          <label>Nama Barang</label>
          <div class="input">
            <input class="border" type="text" name="nama-barang">
          </div>
        </div>

        <div>
          <label>Harga /hari</label>
          <div class="input">
            <input class="border" type="text" name="harga">
          </div>
        </div>
      </div>

      <div>
        <div>
          <label>Kategori</label>
          <div class="input">
            <select class="border" name="kategori">
              <option value="elektonik">Elektonik</option>
              <option value="alat-tulis">Alat-tulis</option>
              <option value="pakaian">Pakaian</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>
        </div>

        <div>
          <label>Stok</label>
          <div class="input">
            <input class="border" type="number" name="stok">
          </div>
        </div>
      </div>
    </div>

    <div class="akhir">
      <div class="deskripsi">
        <label>Deskripsi Teknis & Kelengkapan Fisik</label>
        <div>
          <textarea class="tenga" raws="4" name="deskripsi"></textarea>
        </div>
      </div>

      <div class="too">
        <label>Upload Foto barang</label>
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
      
    </div>
    

    <div class="button">
      <button class="simpan" name="simpan">Simpan barang</button>
    </div>

  </form>

  <script src="../js/uploadFoto_preview.js"></script>
  <script src="../js/mencegah-huruf.js"></script>
</body>

</html>