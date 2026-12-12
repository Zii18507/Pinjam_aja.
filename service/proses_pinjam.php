<?php
session_start();

require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../main/katalog.php');
    exit;
}

if (!$db) {
    die("Koneksi database gagal.");
}

$idUser     = isset($_SESSION['id_user']) ? (int)$_SESSION['id_user'] : 0;
$idBarang   = isset($_POST['id_barang']) ? (int)$_POST['id_barang'] : 0;
$jumlah     = isset($_POST['jumlah']) ? max(1, (int)$_POST['jumlah']) : 1;
$jumlahHari = isset($_POST['jumlah_hari']) ? max(1, (int)$_POST['jumlah_hari']) : 1;

if ($idBarang <= 0) {
    die("Data barang tidak valid.");
}

$stmtBarang = $db->prepare("SELECT harga FROM barang WHERE id = ? LIMIT 1");
$stmtBarang->bind_param("i", $idBarang);
$stmtBarang->execute();
$resBarang = $stmtBarang->get_result();

if (!$resBarang || $resBarang->num_rows === 0) {
    die("Barang tidak ditemukan di database.");
}

$dataBarang = $resBarang->fetch_assoc();
$hargaAsli  = (int)($dataBarang['harga'] ?? 0);
$totalHarga = $hargaAsli * $jumlah * $jumlahHari;
$status     = 'Dipinjam';

$stmtInsert = $db->prepare("
    INSERT INTO barang_dipinjam (id_user, id_barang, jumlah, jumlah_hari, total_harga, status)
    VALUES (?, ?, ?, ?, ?, ?)
");
$stmtInsert->bind_param("iiiiis", $idUser, $idBarang, $jumlah, $jumlahHari, $totalHarga, $status);

if ($stmtInsert->execute()) {
    header("Location: ../main/riwayat.php?pinjam=sukses");
    exit;
} else {
    die("Gagal menyimpan peminjaman: " . $stmtInsert->error);
}