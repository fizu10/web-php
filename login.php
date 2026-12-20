<?php
    include "service/database.php";

    session_start();

    if(isset($_SESSION["isLogin"])){
        header('location: dashboard.php');
    }

    $msg = "";

    if (isset($_POST['login'])){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $hash_password = hash("md5", $password);

        $sql = "SELECT * FROM base WHERE name='$username' AND password='$hash_password'";

        $result = $db->query($sql);

        if ($result->num_rows > 0){
            $data = $result->fetch_assoc();
            $_SESSION["username"] = $data['name'];
            $_SESSION["isLogin"] = true;
            header("location: dashboard.php");
        }else {
            $msg = "data tidak ada";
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
    <h3>MASUK AKUN</h3>
    <i><?= $msg ?></i>
    <form action="login.php" method="POST">
        <input type="username" placeholder="ahmad ghozali" name="username">
        <input type="password" placeholder="password" name="password">
        <button type="submit" name="login">Submit</button>
    </form>
    <?php
        include "layout/footer.html";
    ?>
</body>
</html>