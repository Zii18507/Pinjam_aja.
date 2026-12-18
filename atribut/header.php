<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="header.css">
</head>
<body>
    <header>
        <img class="logo" src="../assets/logo.png" alt="Logo">
        <a class="Judull" href="home.php" style="font-weight: bold; font-size: 26px;">PINJAM AJA</a>
        <nav>
            <a class="menu-link" href="../main/Pengembalian.php">Pengembalian barang</a>
            <a class="menu-link" href="../main/manajemen_barang.php">Manajemen barang</a>
            <a class="menu-link" href="../main/riwayat.php">Riwayat</a>
        </nav>
        <b class="nama"><?= $_SESSION["nama"] ?></b>
        <b class="foto"><?= strtoupper(mb_substr($_SESSION["nama"] ?? 'U', 0,1, 'UTF-8')); ?></b>
    </header>
</body>
</html>