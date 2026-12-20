<?php

include "service/database.php";

session_start();

if(isset($_SESSION["isLogin"])){
    header('location: dashboard.php');
}

$msg = "";

if (isset($_POST["register"])){
    $username = $_POST["username"];
    $password = $_POST["password"];
    $hash_password = hash("md5", $password);

    try {
        $sql = "INSERT INTO base (name, password) VALUES ('$username', '$hash_password')";

        if($db->query($sql)){
            $msg = "Silahkan masuk";
        }else {
            $msg =  "Gagal masuk";
        }
    } catch (mysqli_sql_exception $e) {
        $msg = "terjai error : " . $e;  
    }
    $db->close();

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
        include "layout/header.html";
    ?>
    <h3>DAFTAR AKUN</h3>
    <i><?= $msg ?></i>
    <form action="register.php" method="POST">
        <input type="text" placeholder="ahmad ghozali" name="username">
        <input type="password" placeholder="password" name="password">
        <button type="submit" name="register">Submit</button>
    </form>
    <?php
        include "layout/footer.html";
    ?>
</body>
</html>