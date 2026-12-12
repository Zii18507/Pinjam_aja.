<?php
require_once "../service/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id        = $_POST["id"] ?? "";
    $nama      = trim($_POST["nama_barang"] ?? "");
    $kategori  = trim($_POST["kategori"] ?? "");
    $harga     = $_POST["harga"] ?? 0;
    $stok      = $_POST["stok"] ?? 0;
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    if ($id === "" || $nama === "" || $kategori === "") {
        header("Location: manajemen_barang.php");
        exit;
    }

    $fotoBaru = null;

    if (!empty($_FILES["foto_barang"]["name"]) && $_FILES["foto_barang"]["error"] === UPLOAD_ERR_OK) {
        $folderUpload = "../uploads/";
        if (!is_dir($folderUpload)) {
            mkdir($folderUpload, 0777, true);
        }

        $ekstensi = strtolower(pathinfo($_FILES["foto_barang"]["name"], PATHINFO_EXTENSION));
        $boleh    = ["jpg", "jpeg", "png", "webp", "jfif"];

        if (in_array($ekstensi, $boleh)) {
            $namaFileBaru = "barang_" . time() . "_" . uniqid() . "." . $ekstensi;
            $targetPath   = $folderUpload . $namaFileBaru;

            if (move_uploaded_file($_FILES["foto_barang"]["tmp_name"], $targetPath)) {
                $fotoBaru = "../uploads/" . $namaFileBaru;
            }
        }
    }

    if ($fotoBaru !== null) {
        $stmt = $db->prepare("UPDATE barang SET nama_barang = ?, kategori = ?, harga = ?, stok = ?, deskripsi = ?, foto_barang = ? WHERE id = ?");
        $stmt->bind_param("ssiissi", $nama, $kategori, $harga, $stok, $deskripsi, $fotoBaru, $id);
    } else {
        $stmt = $db->prepare("UPDATE barang SET nama_barang = ?, kategori = ?, harga = ?, stok = ?, deskripsi = ? WHERE id = ?");
        $stmt->bind_param("ssiisi", $nama, $kategori, $harga, $stok, $deskripsi, $id);
    }

    $stmt->execute();
    $stmt->close();
    $db->close();

    header("Location: manajemen_barang.php");
    exit;
}

header("Location: manajemen_barang.php");
exit;