<?php
    include "../service/database.php";
    session_start();

    $Login_message = "";

    if(isset($_POST['login'])) {
        $nama = $_POST["nama"];
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        $sql = "SELECT * FROM data_user WHERE nama='$nama' AND email='$email' AND password='$password'";

        $result = $db->query($sql);

        if($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            $_SESSION["nama"] = $data["nama"];
            $_SESSION["is_login"] = true;

            header("location: Home.php");
            exit;
        }else {
            $Login_message = "Nama, email, atau password tidak valid.";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Aja</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <div class="container">
        <div class="tapbbar">
            <img src="../assets/logo.png" alt="Logo" class="logo">

            <div>
                <b>Masuk Ke Pinjam Aja</b>
                <p class="pp">Silahkan masuk menggunakan akun email anda</p>
            </div>
        </div>
        <form action="login.php" method="POST" class="pipit">

            <div class="input">
                <label>Nama</label>
                <div class="input-container radius">
                    <img class="logo-input" src="../assets/User.png" style="width: 30px;">
                    <input type="text" name="nama">
                </div>
            </div>
            
            <div class="input">
                <label>Email</label>
                <div class="input-container radius">
                    <img class="logo-input" src="../assets/carbon_email.png" style="width: 30px;">
                    <input type="text" name="email">
                </div>
            </div>           
                
            <div class="input">
                <label>Password</label>
                <div class="input-container radius">
                    <img class="logo-input" src="../assets/Lock.png" style="width: 30px;">
                    <input class="pw" type="password" id="Password" name="password"/>
                    <img class="logo-input" id="toggleMata" src="../assets/mataCoret.png" alt="Lihat password" style="cursor: pointer;  style=width: 25px; height: 22px;">
                </div>
            </div>
            
            <i><?= $Login_message ?></i>
            <button name="login" class="radius" type="submit">Masuk Sekarang  <img class="arrow" src="../assets/charm_arrow-right.png" alt="Arrow"></button>
            
            <p class="p">Belum Punya Akun? <a href="Daftar_akun.php">Daftar Sekarang</a></p>
        </form>
        
    </div>

    <script src="../js/password.js"></script>
</body>
</html