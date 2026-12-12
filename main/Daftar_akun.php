<?php
    include "../service/database.php";
    $Login_message = "";

    if (isset($_POST["daftar"])) {
    $nama     = trim($_POST["nama"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $nik      = trim($_POST["nik"] ?? "");
    $password = $_POST["password"] ?? "";
    $alamat   = trim($_POST["alamat"] ?? "");

    if ($nama === "" || $email === "" || $nik === "" || $password === "" || $alamat === "") {
        $Login_message = "Isi semua data dengan benar!.";
    } else {
        $stmt = $db->prepare("INSERT INTO data_user (nama, email, nik, password, alamat) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssss", $nama, $email, $nik, $password, $alamat);
            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $Login_message = "Isi semua data dengan benar!.";
            }
        } else {
            $Login_message = "Terjadi kesalahan dalam mendaftar.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam_aja</title>
    <link rel="stylesheet" href="../css/daftar_akun.css">
</head>
<body>
    <form action="Daftar_akun.php" method="POST" class="container">

        <div class="tapbbar">
            <img src="../assets/logo.png" alt="Logo" class="logo">

            <div>
                <b>Buat akun pinjam aja</b>
                <p class="pp">Daftar untuk mulai meminjam</p>
            </div>
        </div>
        <div class="dew">
            <div class="input">
                <div>
                    <label>Nama Lengkap</label>
                    <div class="inp">
                        <img class="img" src="../assets/User.png">
                        <input type="text" name="nama"/>
                    </div>
                </div>
                <div>
                    <label for="Email">Email</label>
                    <div class="inp">
                        <img class="img" src="../assets/carbon_email.png">
                        <input type="text" name="email"/>
                    </div>
                </div>
            </div>
            
            <div class="input">
                <div>
                    <label for="nim">NIK</label>
                    <div class="inp">
                        <img class="img" src="../assets/Credit card.png">
                        <input type="text" name="nik"/>
                    </div>
                </div>
                <div>
                    <label for="Password">Password</label>
                    <div class="inp lebar">
                        <img class="img" src="../assets/Lock.png">
                        <input class="pw" type="password" id="Password" name="password"/>
                        <img class="img" id="toggleMata" src="../assets/mataCoret.png" alt="Lihat password" style="cursor: pointer;">
                    </div>
                </div>
            </div>

        </div>

        <div action="Daftar_akun.php" method="POST" class="bawa">
            <div class="lokasi">
                <label for="alamat">Alamat Lengkap</label>
                <div class="map">
                    <img class="img" src="../assets/Map pin.png">
                    <input class="ni" type="text" name="alamat"/> 
                </div>
            </div>

            <i><?= $Login_message ?? "" ?></i>
            <button name="daftar" type="submit">Daftar Sekarang  <img class="arrow" src="../assets/charm_arrow-right.png" alt="Arrow"></button>
            
            <p class="p">Sudah Punya akun? <a href="login.php">Masuk</a></p>
        </div>
    </form>

    <script src="../js/mencegah-huruf.js"></script>
    <script src="../js/password.js"></script>
</body>
</html>