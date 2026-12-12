<?php
include "../service/database.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id > 0) {
    $cek = $db->query("SELECT foto_barang FROM barang WHERE id = $id");
    if ($cek && $cek->num_rows > 0) {
        $data = $cek->fetch_assoc();
        $namaFile = $data["foto_barang"];
        
        if (!empty($namaFile)) {
            $pathFoto = __DIR__ . "/../uploads/barang/" . basename($namaFile);
            if (file_exists($pathFoto)) {
                unlink($pathFoto);
            }
        }
    }

    $db->query("DELETE FROM barang WHERE id = $id");
}

header("Location: ../main/manajemen_barang.php");
exit;