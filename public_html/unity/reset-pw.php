<?php 

use phpmailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require "./phpmailer/src/Exception.php";
require "./phpmailer/src/PHPMailer.php";
require "./phpmailer/src/SMTP.php";

date_default_timezone_set("Asia/Bangkok");
    $email = $_GET['email'];
    $conn = new mysqli(
        "localhost",
        "u654450900_unityf",
        "Unityf1!",
        "u654450900_unity"
    );
    function get_random()
    {
        $letters = ["a","b","c","d","e","f","g","h","i","j","k","l","m","n","o","p","q","r","s","t","u","v","w","x","y","z","A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V", "W","X","Y","Z",];
        $numbers = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"];
        $symbols = ["!", '$', "&", "(", ")", "*", "+"];
        $passwordList = [];
        $code = "";
        for ($char = 0; $char < 10; $char++) {
            $passwordList[] = $letters[array_rand($letters)];
            $passwordList[] = $symbols[array_rand($symbols)];
            $passwordList[] = $numbers[array_rand($numbers)];
        }
        foreach ($passwordList as $char) {
            $code .= $char;
        }
        return $code;
    }
    $pw_code = get_random();
    $time = date("Y-m-d H:i:s");
    $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = $conn->query($sql);
        if ($result) {
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $name = $user['nama'];
            } else {
                echo '404';
                return 0;
            }
        }
    $sql = "UPDATE users SET time = ?, pwcode = ? WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $time, $pw_code, $email);
    $stmt->execute();
     $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = "acrides.help@gmail.com";
    $mail->Password = "hinh kxao ccjx uxgw";
    $mail->SMTPSecure = "ssl";
    $mail->Port = 465;
    $mail->isHTML(true);
    $mail->setFrom("acrides.help@gmail.com");
    $mail->addAddress($email);
    $mail->Subject = "Reset Kata Sandi Unity Fashion";
    $mail->Body = "Reset Kata Sandi Unity Fashion Anda<br><br>Halo $name!<br><br>Buka link ini untuk mengubah password anda: unity.acsrides.com/reset-password/$pw_code<br>LINK BERAKHIR SETELAH 15 MINUTES";
    $mail->send();
    $sent = true;
    echo 'ok';
?>
