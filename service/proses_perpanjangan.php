<?php
require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../main/riwayat.php');
    exit;
}

if (!$db) {
    die("Koneksi database gagal.");
}

$idPinjam    = isset($_POST['id_pinjam']) ? (int)$_POST['id_pinjam'] : 0;
$tambahHari  = isset($_POST['tambah_hari']) ? (int)$_POST['tambah_hari'] : 0;
$metodeBayar = trim($_POST['bayar'] ?? ($_POST['metode_bayar'] ?? ''));

if ($idPinjam <= 0 || $tambahHari <= 0) {
    die("Data perpanjangan tidak valid.");
}

$stmt = $db->prepare("
    UPDATE barang_dipinjam
    SET jumlah_hari = jumlah_hari + ?
    WHERE id = ? AND status = 'Dipinjam'
");
$stmt->bind_param("ii", $tambahHari, $idPinjam);

if ($stmt->execute()) {
    header('Location: ../main/riwayat.php?perpanjang=sukses');
    exit;
} else {
    die("Gagal memperpanjang peminjaman: " . $stmt->error);
}