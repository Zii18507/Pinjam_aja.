<?php
    include "../service/database.php";

?>
    

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Aja</title>
    <link rel="stylesheet" href="../css/home.css">
</head>
<body>

    <?php include "../atribut/header.php" ?>

    <main>
        <div>
            <h1>Selamat datang di<br>Pinjam Aja!</h1>
            <p>
                Solusi Praktis Peminjaman perlengkapan Barang Anda.<br>
                Temukan Kamera, Infokus, Tripod
            </p>

            <div class="tombol">
                <a href="katalog.php">
                    <button style="cursor: pointer;"><img src="../assets/keranjang.png" alt="pinjam">Pinjam Barang</button>
                </a>

                <a href="upload.php">
                    <button style="cursor: pointer;"><img src="../assets/upload.png" alt="upload">Upload Barang</button>
                </a>
            </div>

        </div>

        <img class="barang" src="../assets/gambar.png" alt="Gambar barang">
    </main>

    <a class="peraturan" href="peraturan.html">Peraturan !</a>

</body>
</html>