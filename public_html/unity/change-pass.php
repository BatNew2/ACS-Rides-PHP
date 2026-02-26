<?php 

use phpmailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require "./phpmailer/src/Exception.php";
require "./phpmailer/src/PHPMailer.php";
require "./phpmailer/src/SMTP.php";
session_start();
date_default_timezone_set("Asia/Bangkok");
    $conn = new mysqli(
        "localhost",
        "u654450900_unityf",
        "Unityf1!",
        "u654450900_unity"
    );
    $email = $_GET['email'];
    $e = "";
    $password = md5($_GET["password"] . "Unity123");
    $sql = "UPDATE users SET time = ?, pwcode = ?, password = ? WHERE phone = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $e,  $e, $password, $email);
    $stmt->execute();
    $_SESSION['username'] = $email;
    echo 'ok';
?>
