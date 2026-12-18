<?php
require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../main/Pengembalian.php');
    exit;
}

if (!$db) {
    die("Koneksi database gagal.");
}

$idPinjam = isset($_POST['id_pinjam']) ? (int)$_POST['id_pinjam'] : 0;

if ($idPinjam <= 0) {
    die("Pilih barang yang ingin dikembalikan terlebih dahulu.");
}

$stmt = $db->prepare("
    UPDATE barang_dipinjam
    SET status = 'Dikembalikan'
    WHERE id = ? AND status = 'Dipinjam'
");
$stmt->bind_param("i", $idPinjam);

if ($stmt->execute()) {
    header('Location: ../main/riwayat.php?kembali=sukses');
    exit;
} else {
    die("Gagal memproses pengembalian: " . $stmt->error);
}