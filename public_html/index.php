<?php
use phpmailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require "./phpmailer/src/Exception.php";
require "./phpmailer/src/PHPMailer.php";
require "./phpmailer/src/SMTP.php";
$conn = new mysqli(
    "localhost",
    "u654450900_acrides",
    "ACridesdatabase1!",
    "u654450900_ac_rides"
);
if ($conn->connect_error) {
    die("" . $conn->connect_error);
}
date_default_timezone_set("Asia/Bangkok");
$request = $_SERVER["REQUEST_URI"];
$requestParts = array_filter(explode("/", $request));
$action = isset($requestParts[1]) ? $requestParts[1] : "";
session_start();
if (isset($_SESSION["username"])) {
    $username = $_SESSION["username"];
}
function get_random()
{
    $letters = [
        "a",
        "b",
        "c",
        "d",
        "e",
        "f",
        "g",
        "h",
        "i",
        "j",
        "k",
        "l",
        "m",
        "n",
        "o",
        "p",
        "q",
        "r",
        "s",
        "t",
        "u",
        "v",
        "w",
        "x",
        "y",
        "z",
        "A",
        "B",
        "C",
        "D",
        "E",
        "F",
        "G",
        "H",
        "I",
        "J",
        "K",
        "L",
        "M",
        "N",
        "O",
        "P",
        "Q",
        "R",
        "S",
        "T",
        "U",
        "V",
        "W",
        "X",
        "Y",
        "Z",
    ];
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

switch ($action) {
    case "":
        return include "home.php";
    case "signup":
        if (isset($_SESSION["username"])) {
            header("Location: /dashboard");
            die();
        }
        $current = "signup";
        $errore = "";
        $fullnamee = "";
        $gradee = "";
        $classe = "";
        $emaile = "";
        $phonee = "";
        $passworde = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $errors = 0;
            if (!$_POST["fullname"] != "") {
                $fullnamee =
                    "<span style='color:red'>Please select your fullname</span>";
                $errors += 1;
            }
            if (!$_POST["grade"] != "") {
                $gradee =
                    "<span style='color:red'>Please select your grade</span>";
                $errors += 1;
            }
            if (!$_POST["class"] != "") {
                $classe =
                    "<span style='color:red'>Please select your class</span>";
                $errors += 1;
            }
            if (!str_contains($_POST["email"], "acsjakarta.sch.id")) {
                $emaile =
                    "<span style='color:red'>Please use an ACS Jakarta email</span>";
                $errors += 1;
            }
            if (!$_POST["phone"] != "") {
                $phonee =
                    "<span style='color:red'>Please enter a phone number</span>";
                $errors += 1;
            }
            if (!$_POST["password"] != "") {
                $passworde =
                    "<span style='color:red; margin-bottom: -100%;'>Please enter a password</span>";
                $errors += 1;
            } elseif (
                strlen(trim($_POST["password"])) < 8 or
                strlen(trim($_POST["password"])) > 50
            ) {
                $passworde =
                    "<span style='color:red;'>Password must be between 8-50 characters</span>";
                $errors += 1;
            }
            if ($errors == 0) {
                if (
                    mysqli_num_rows(
                        mysqli_query($conn, "SHOW TABLES LIKE 'verifier'")
                    ) == 0
                ) {
                    $verifier = "CREATE TABLE verifier ( 
                id INTEGER NOT NULL AUTO_INCREMENT, 
                email TEXT NOT NULL, 
                name TEXT NOT NULL, 
                code TEXT NOT NULL, 
                time TEXT NOT NULL, 
                sent BOOLEAN NOT NULL, 
                verifier INTEGER NOT NULL, 
                PRIMARY KEY (id), 
                UNIQUE (email), 
                UNIQUE (code) 
              )";
                    if (mysqli_query($conn, $verifier)) {
                        echo "Table verifier created successfully";
                    } else {
                        echo "Error creating table: " . mysqli_error($conn);
                    }
                }
                try {
                    $email = $_POST["email"];
                    $password = md5($_POST["password"] . "ACRidesuser");
                    $phone = $_POST["phone"];
                    $fullname = $_POST["fullname"];
                    $nickname = $_POST["nickname"];
                    $grade = $_POST["grade"];
                    $grade_class = $_POST["class"];
                    date_default_timezone_set("Asia/Bangkok");
                    $join_date = date("Y-m-d H:i:s");
                    $verified = false;
                    $last_upd = "2023-12-05 14:24:57";
                    $pw_code = get_random();
                    $car = null;
                    $bio = null;
                    $request = null;
                    $sql = "INSERT INTO users (email, phone, password, fullname, nickname, grade, grade_class, join_date, verified, last_upd, pw_code, car, bio, request)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                    $stmt = $conn->prepare($sql);
                    if ($stmt) {
                        $stmt->bind_param(
                            "sssssissbsssss",
                            $email,
                            $phone,
                            $password,
                            $fullname,
                            $nickname,
                            $grade,
                            $grade_class,
                            $join_date,
                            $verified,
                            $last_upd,
                            $pw_code,
                            $car,
                            $bio,
                            $request
                        );
                        if ($stmt->execute()) {
                            echo "New record created successfully";
                        } else {
                            echo "Error: " . $stmt->error;
                        }
                        $stmt->close();
                    } else {
                        echo "Error in preparing statement: " . $conn->error;
                    }
                    $code = get_random();
                    $date = "2023-12-05 14:24:57";
                    $rand = rand(10000, 99999);
                    $sql = "INSERT INTO verifier (email, name, code, time, sent, verifier)
        VALUES (?, ?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    if ($stmt) {
                        $stmt->bind_param(
                            "ssssbi",
                            $email,
                            $fullname,
                            $code,
                            $date,
                            $verified,
                            $rand
                        );

                        if ($stmt->execute()) {
                            echo "New record created successfully";
                        } else {
                            echo "Error: " . $stmt->error;
                        }
                        $stmt->close();
                        header("Location: /verify/" . $code);
                        die();
                    } else {
                        echo "Error in preparing statement: " . $conn->error;
                    }
                } catch (mysqli_sql_exception $e) {
                    $error = "Account already made";
                }
            }
        }
        return include "signup.php";

    case "verify":
        $current = "verify";
        $error = "";
        $code = isset($requestParts[2]) ? $requestParts[2] : "";
        if ($code == "") {
            header("Location: /login");
            die();
        } else {
            $sql = "SELECT * FROM verifier WHERE code = '$code'";

            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $data = $result->fetch_assoc();
                } else {
                    $error = "NO ACCOUNT FOUND";
                }
            } else {
                echo "Error: " . $conn->error;
            }
            $email = $data["email"];
            $sql = "SELECT * FROM users WHERE email = '$email'";

            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                } else {
                    $error = "NO ACCOUNT FOUND";
                }
            } else {
                echo "Error: " . $conn->error;
            }
            $dateString1 = date($data["time"]);
            $dateString2 = date("Y-m-d H:i:s");

            $date1 = new DateTime($dateString1);
            $date2 = new DateTime($dateString2);

            $interval = $date2->diff($date1);
            $secondsDifference =
                $interval->s +
                $interval->i * 60 +
                $interval->h * 3600 +
                $interval->days * 86400;
            if ($secondsDifference > 900) {
                $rand = rand(10000, 99999);
                $sent = false;
                $time = date("Y-m-d H:i:s");
                $sql =
                    "UPDATE verifier SET sent = ?, time = ?, verifier = ? WHERE email = ?";
                $stmt = $conn->prepare($sql);
                if ($stmt) {
                    $stmt->bind_param("bsis", $sent, $time, $rand, $email);

                    if ($stmt->execute()) {
                        echo "Column updated successfully";
                    } else {
                        echo "Error updating column: " . $stmt->error;
                    }

                    // Close the statement
                    $stmt->close();
                } else {
                    echo "Error in preparing statement: " . $conn->error;
                }
                $sql = "SELECT * FROM verifier WHERE code = '$code'";

                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $data = $result->fetch_assoc();
                    }
                }
                if ($data["sent"] == 0) {
                    $code = $data["verifier"];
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
                    $mail->Subject = $code;
                    $mail->Body = "ACS Rides Verification Code<br><br>Hello ACS Rides User!<br><br> $code is your verification code<br>VERIFICATION CODE EXPIRES IN 15 MINUTES";
                    $mail->send();
                }
            }
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if ($_POST["ver_code"] == $data["verifier"]) {
                    $sql = "UPDATE users SET verified = ? WHERE email = ?";
                    $stmt = $conn->prepare($sql);
                    $verifiedupd = 1;
                    // Bind parameters
                    $stmt->bind_param("is", $verifiedupd, $email);

                    // Execute the update
                    $stmt->execute();
                    // Check for errors
                    if ($stmt->errno) {
                        echo "Error updating record: " . $stmt->error;
                    } else {
                        echo "Record updated successfully";
                    }

                    $_SESSION["username"] = $user["email"];
                    header("Location: /");
                    die();
                } else {
                    $error = "WRONG VERIFICATION CODE";
                }
            }
            $code = $data["verifier"];
            $verify_code = isset($requestParts[2]) ? $requestParts[2] : "";

            return include "verify.php";
        }
    case "resend":
        $verify_code = isset($requestParts[2]) ? $requestParts[2] : "";
        $sql = "SELECT * FROM verifier WHERE code = '$verify_code'";

        $result = $conn->query($sql);

        if ($result) {
            if ($result->num_rows > 0) {
                $data = $result->fetch_assoc();
            }
        }
        $code = $data["verifier"];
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
        $mail->addAddress($data["email"]);
        $mail->Subject = $code;
        $mail->Body = "ACS Rides Verification Code<br><br>Hello ACS Rides User!<br><br> $code is your verification code<br>VERIFICATION CODE EXPIRES IN 15 MINUTES";
        $mail->send();
        header("Location: /verify/$verify_code");
        die();
    case "login":
        if (isset($_SESSION["username"])) {
            header("Location: /dashboard");
            die();
        }
        $current = "login";
        $error = "";
        $errors = 0;
        $emaile = "";
        $passworde = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if ($_POST["email"] == "") {
                $emaile =
                    "<span style='color:red;'>Please enter an email address</span>";
                $errors++;
            }
            if ($_POST["password"] == "") {
                $passworde =
                    "<span style='color:red;'>Please enter a password</span>";
                $errors++;
            }
            if ($errors == 0) {
                $email = $_POST["email"];
                $sql = "SELECT * FROM users WHERE email = '$email'";
                $result = $conn->query($sql);
                if ($result) {
                    if ($result->num_rows > 0) {
                        $data = $result->fetch_assoc();
                        if (
                            md5($_POST["password"] . "ACRidesuser") !=
                            $data["password"]
                        ) {
                            $error = "Wrong Password";
                        } else {
                            if ($data["verified"] == "0") {
                                $sql = "SELECT * FROM verifier WHERE email = '$email'";
                                $result = $conn->query($sql);
                                if ($result) {
                                    if ($result->num_rows > 0) {
                                        $ver = $result->fetch_assoc();
                                    }
                                }
                                $verify_code = $ver["code"];
                                header("Location: /verify/$verify_code");
                                die();
                            }
                            $_SESSION["username"] = $data["email"];
                            header("Location: /dashboard");
                            die();
                        }
                    } else {
                        $error = "Account not found/created";
                    }
                }
            }
        }
        return include "login.php";

    case "logout":
        session_destroy();
        header("Location: /");
        die();

    case "deploy":
    if (
        mysqli_num_rows(mysqli_query($conn, "SHOW TABLES LIKE 'users'")) ==
        0
    ) {
        $users = "CREATE TABLE users ( 
        id INTEGER NOT NULL AUTO_INCREMENT, 
        email TEXT NOT NULL, 
        phone TEXT NOT NULL, 
        password TEXT NOT NULL, 
        fullname TEXT NOT NULL, 
        nickname TEXT NOT NULL, 
        grade TEXT NOT NULL, 
        grade_class TEXT NOT NULL, 
        join_date TEXT NOT NULL, 
        verified BOOLEAN NOT NULL, 
        last_upd TEXT NOT NULL, 
        pw_code TEXT NOT NULL, 
        car TEXT, profile TEXT, 
        bio TEXT, 
        request TEXT, 
        PRIMARY KEY (id), UNIQUE (email), UNIQUE (pw_code), UNIQUE (car) 
    )";
        if (mysqli_query($conn, $users)) {
            echo "Table users created successfully";
        } else {
            echo "Error creating table: " . mysqli_error($conn);
        }
    }
    if (
        mysqli_num_rows(
            mysqli_query($conn, "SHOW TABLES LIKE 'verifier'")
        ) == 0
    ) {
        $verifier = "CREATE TABLE verifier ( 
        id INTEGER NOT NULL AUTO_INCREMENT, 
        email TEXT NOT NULL, 
        name TEXT NOT NULL, 
        code TEXT NOT NULL, 
        time TEXT NOT NULL, 
        sent BOOLEAN NOT NULL, 
        verifier INTEGER NOT NULL, 
        PRIMARY KEY (id), 
        UNIQUE (email), 
        UNIQUE (code) 
        )";
        if (mysqli_query($conn, $verifier)) {
            echo "Table verifier created successfully";
        } else {
            echo "Error creating table: " . mysqli_error($conn);
        }
    }
    if (
        mysqli_num_rows(
            mysqli_query($conn, "SHOW TABLES LIKE 'requests'")
        ) == 0
    ) {
        $requests = "CREATE TABLE requests ( 
        id INTEGER NOT NULL AUTO_INCREMENT, 
        days TEXT NOT NULL, 
        email TEXT NOT NULL, 
        address TEXT NOT NULL, 
        location TEXT NOT NULL, 
        code TEXT NOT NULL, 
        registered TEXT NOT NULL, 
        interested TEXT, 
        note TEXT, 
        matched BOOLEAN,
        PRIMARY KEY (id), UNIQUE (code) )";
        if (mysqli_query($conn, $requests)) {
            echo "Table verifier created successfully";
        } else {
            echo "Error creating table: " . mysqli_error($conn);
        }
    }
    if (
        mysqli_num_rows(
            mysqli_query($conn, "SHOW TABLES LIKE 'set_requests'")
        ) == 0
    ) {
        $requests = "CREATE TABLE set_requests ( 
        id INTEGER NOT NULL AUTO_INCREMENT, 
        days TEXT NOT NULL, 
        email TEXT NOT NULL, 
        address TEXT NOT NULL, 
        location TEXT NOT NULL, 
        code TEXT NOT NULL, 
        registered TEXT NOT NULL, 
        interested TEXT, 
        note TEXT, 
        PRIMARY KEY (id), UNIQUE (code) )";
        if (mysqli_query($conn, $requests)) {
            echo "Table verifier created successfully";
        } else {
            echo "Error creating table: " . mysqli_error($conn);
        }
    }
    if (
        mysqli_num_rows(
            mysqli_query($conn, "SHOW TABLES LIKE 'notifications'")
        ) == 0
    ) {
        $notifications = "CREATE TABLE notifications ( 
        id INTEGER NOT NULL AUTO_INCREMENT, 
        email TEXT NOT NULL, 
        name TEXT NOT NULL, 
        body TEXT NOT NULL, 
        code TEXT NOT NULL, 
        time TEXT NOT NULL,
        PRIMARY KEY (id), UNIQUE (code) )";
        if (mysqli_query($conn, $notifications)) {
            echo "Table verifier created successfully";
        } else {
            echo "Error creating table: " . mysqli_error($conn);
        }
    }
    if (
        mysqli_num_rows(
            mysqli_query($conn, "SHOW TABLES LIKE 'matches'")
        ) == 0
    ) {
        $matches = "CREATE TABLE matches ( 
        id INTEGER NOT NULL AUTO_INCREMENT, 
        days TEXT NOT NULL, 
        car_user TEXT NOT NULL, 
        car TEXT NOT NULL, 
        admin TEXT NOT NULL, 
        request TEXT NOT NULL, 
        request_user TEXT NOT NULL, 
        code TEXT NOT NULL, 
        registered TEXT NOT NULL, 
        note TEXT, 
        PRIMARY KEY (id), UNIQUE (code) )";
        if (mysqli_query($conn, $matches)) {
            echo "Table verifier created successfully";
        } else {
            echo "Error creating table: " . mysqli_error($conn);
        }
    }
    if (
        mysqli_num_rows(mysqli_query($conn, "SHOW TABLES LIKE 'cars'")) == 0
    ) {
        $cars = "CREATE TABLE cars ( 
        id INTEGER NOT NULL AUTO_INCREMENT, 
        days TEXT NOT NULL, 
        owner TEXT NOT NULL, 
        address TEXT NOT NULL, 
        location TEXT NOT NULL, 
        code TEXT NOT NULL, 
        registered TEXT NOT NULL, 
        interested TEXT, 
        note TEXT, 
        matched BOOLEAN,
        PRIMARY KEY (id), UNIQUE (code) )";
        if (mysqli_query($conn, $cars)) {
            echo "Table verifier created successfully";
        } else {
            echo "Error creating table: " . mysqli_error($conn);
        }
    }
    if (
        mysqli_num_rows(mysqli_query($conn, "SHOW TABLES LIKE 'set_cars'")) == 0
    ) {
        $cars = "CREATE TABLE set_cars ( 
        id INTEGER NOT NULL AUTO_INCREMENT, 
        days TEXT NOT NULL, 
        owner TEXT NOT NULL, 
        address TEXT NOT NULL, 
        location TEXT NOT NULL, 
        code TEXT NOT NULL, 
        registered TEXT NOT NULL, 
        interested TEXT, 
        note TEXT, 
        matched BOOLEAN,
        PRIMARY KEY (id), UNIQUE (code) )";
        if (mysqli_query($conn, $cars)) {
            echo "Table verifier created successfully";
        } else {
            echo "Error creating table: " . mysqli_error($conn);
        }
    }
    if (
        mysqli_num_rows(mysqli_query($conn, "SHOW TABLES LIKE 'admins'")) ==
        0
    ) {
        $admins =
            "CREATE TABLE admins ( id INTEGER NOT NULL, email TEXT NOT NULL,  UNIQUE (email) )";
        if (mysqli_query($conn, $admins)) {
            echo "Table verifier created successfully";
        } else {
            echo "Error creating table: " . mysqli_error($conn);
        }
    }
    header("Location: /");
    die();

    case "reset-password":
        $sent = false;
        $code = isset($requestParts[2]) ? $requestParts[2] : "";
        $error = "";
        if ($code != "") {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if ($_POST["password"] == "") {
                    $error = "Please enter a password";
                } elseif (
                    strlen(trim($_POST["password"])) < 8 or
                    strlen(trim($_POST["password"])) > 50
                ) {
                    $error = "Password must be between 8 to 50 characters";
                } else {
                    $sql = "UPDATE users SET password = ? WHERE pw_code = ?";
                    $stmt = $conn->prepare($sql);
                    $password = md5($_POST["password"] . "ACRidesuser");
                    if ($stmt) {
                        // Bind parameters
                        $stmt->bind_param("ss", $password, $code);

                        // Execute the statement
                        if ($stmt->execute()) {
                            echo "Column updated successfully";
                            header("Location: /login");
                            die();
                        } else {
                            echo "Error updating column: " . $stmt->error;
                        }
                        $stmt->close();
                    }
                }
            }
            return include "change_password.php";
        } else {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if ($_POST["email"] == "") {
                    $error = "Please enter your email";
                    return include "verify_password.php";
                }
                $email = $_POST["email"];
                $sql = "SELECT * FROM users WHERE email = '$email'";
                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $data = $result->fetch_assoc();
                    } else {
                        $error = "not_found";
                        return include "verify_password.php";
                    }
                    $pw_code = $data["pw_code"];
                    $dateString1 = date($data["last_upd"]);
                    $dateString2 = date("Y-m-d H:i:s");

                    // Convert date strings to DateTime objects
                    $date1 = new DateTime($dateString1);
                    $date2 = new DateTime($dateString2);

                    // Calculate the difference
                    $interval = $date2->diff($date1);
                    $secondsDifference =
                        $interval->s +
                        $interval->i * 60 +
                        $interval->h * 3600 +
                        $interval->days * 86400;
                    if ($secondsDifference > 900) {
                        $email = $data["email"];
                        $pw_code = get_random();
                        $last_upd = date("Y-m-d H:i:s");
                        $sql =
                            "UPDATE users SET last_upd = ?, pw_code = ? WHERE email = ?";
                        $stmt = $conn->prepare($sql);
                        if ($stmt) {
                            // Bind parameters
                            $stmt->bind_param(
                                "sss",
                                $last_upd,
                                $pw_code,
                                $email
                            );

                            // Execute the statement
                            if ($stmt->execute()) {
                                echo "Column updated successfully";
                            } else {
                                echo "Error updating column: " . $stmt->error;
                            }
                            $stmt->close();
                        }
                    }
                    if ($data["nickname"] == "") {
                        $name = explode(" ", $data["fullname"])[0];
                    } else {
                        $name = $data["nickname"];
                    }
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
                    $mail->addAddress($data["email"]);
                    $mail->Subject = "Reset your ACS Rides password";
                    $mail->Body = "ACS Rides Verification Code<br><br>Hello $name!<br><br>Open this link to change your password: acsrides.com/reset-password/$pw_code<br>LINK EXPIRES IN 15 MINUTES";
                    $mail->send();
                    $sent = true;

                    // Close the statement
                }
            }
            return include "verify_password.php";
        }
    case "dashboard":
        if (!isset($_SESSION["username"])) {
            header("Location: /");
            die();
        }
        $user = $_SESSION["username"];
        $sql = "SELECT * FROM cars WHERE owner = '$user'";
        $result = $conn->query($sql);

        if ($result) {
            if ($result->num_rows > 0) {
                $car_code = $result->fetch_assoc();
                $car_code = $car_code["code"];
            }
        } else {
            echo "Error: " . $conn->error;
        }
        $sql = "SELECT * FROM requests WHERE email = '$user'";
        $result = $conn->query($sql);
        if ($result) {
            if ($result->num_rows > 0) {
                $req_code = $result->fetch_assoc();
                $req_code = $req_code["code"];
            }
        } else {
            echo "Error: " . $conn->error;
        }
        $sql = "SELECT * FROM notifications WHERE email = '$user' ORDER BY time";
        $result = $conn->query($sql);
        if ($result) {
            if ($result->num_rows > 0) {
                $notifications = $result->fetch_all(MYSQLI_ASSOC);
            } else {
                $notifications = [];
            }
        } else {
            echo "Error: " . $conn->error;
        }
        return include "dashboard.php";

    case "rideshare":
        if (!isset($_SESSION["username"])) {
            header("Location: /");
            die();
        }
        $way = isset($requestParts[2]) ? $requestParts[2] : "";
        if ($way == "add-car") {
            $addresse = "";
            $daye = "";
            $done = false;
            $passworde = "";
            $error = "";
            $errors = 0;
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if ($_POST["address"] == "") {
                    $addresse = "Please enter your street name";
                    $errors++;
                }
                if (!isset($_POST["monday"])) {
                    $monday = null;
                } else {
                    $monday = $_POST["monday"];
                }
                if (!isset($_POST["tuesday"])) {
                    $tuesday = null;
                } else {
                    $tuesday = $_POST["tuesday"];
                }
                if (!isset($_POST["wednesday"])) {
                    $wednesday = null;
                } else {
                    $wednesday = $_POST["wednesday"];
                }
                if (!isset($_POST["thursday"])) {
                    $thursday = null;
                } else {
                    $thursday = $_POST["thursday"];
                }
                if (!isset($_POST["friday"])) {
                    $friday = null;
                } else {
                    $friday = $_POST["friday"];
                }
                if (
                    $monday == null and
                    $tuesday == null and
                    $wednesday == null and
                    $thursday == null and
                    $friday == null
                ) {
                    $daye = "Please select the days you want to carpool";
                    $errors++;
                }
                if ($errors != 0) {
                    return include "add_car.php";
                }
                $email = $_SESSION["username"];
                $sql = "SELECT * FROM users WHERE email = '$email'";

                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $user = $result->fetch_assoc();
                    } else {
                        $error = "NO ACCOUNT FOUND";
                    }
                } else {
                    echo "Error: " . $conn->error;
                }
                if (
                    $user["password"] == md5($_POST["password"] . "ACRidesuser")
                ) {
                    $days = [$monday, $tuesday, $wednesday, $thursday, $friday];
                    $fdays = "";
                    foreach ($days as $day) {
                        if ($day != null) {
                            $fdays = $fdays . $day . ",";
                        }
                    }
                    $code = get_random();
                    $url = "https://maps.googleapis.com/maps/api/geocode/json?key=AIzaSyAy2rO5YJqd2aZCHdytrYqLe-ucygfKpqI&address=" . urlencode($_POST["address"]);
                    
                    $ch = curl_init();
                    
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    
                    $response = curl_exec($ch);
                    
                    if ($response !== false) {
                        $location = json_decode($response, true);
                    
                        if ($location !== null) {
                        } else {
                            echo "Error decoding JSON response.";
                        }
                    } else {
                        $error = "Please enter a valid address (enter a streetname near you if you think yours is valid)";
                        include "add_car.php";
                    }
                    
                    curl_close($ch);
                    
                    if ($location["status"] ==  'ZERO_RESULTS') {
                        $error = "Please enter a valid address (enter a street name near you if you think yours is valid)";
                        include "add_car.php";
                    }
                    $coor = $location["results"][0]["geometry"]['location']['lat'] . "," . $location["results"][0]["geometry"]['location']['lon'];
                    $address = $_POST["address"];
                    $registered = date("Y-m-d H:i:s");
                    if (isset($_POST["note"])) {
                        $note = $_POST["note"];
                    } else {
                        $note = "";
                    }
                    $interested = "";
                    $sql = "SELECT * FROM cars WHERE owner = '$email'";

                    $result = $conn->query($sql);

                    if ($result) {
                        if ($result->num_rows > 0) {
                            $user = $result->fetch_assoc();
                            $sql = "DELETE FROM cars WHERE owner ='$email'";
                            if ($conn->query($sql) === true) {
                                echo "Record deleted successfully";
                            } else {
                                echo "Error deleting record: " . $conn->error;
                            }
                        } else {
                            $error = "NO ACCOUNT FOUND";
                        }
                    } else {
                        echo "Error: " . $conn->error;
                    }
                    $sql = "INSERT INTO cars (days, owner, address, location, code, registered, interested, note, matched)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $matched = false;

                    $stmt = $conn->prepare($sql);
                    if ($stmt) {
                        $stmt->bind_param(
                            "ssssssssb",
                            $fdays,
                            $email,
                            $address,
                            $coor,
                            $code,
                            $registered,
                            $interested,
                            $note,
                            $matched,
                        );
                        // Execute the statement
                        if ($stmt->execute()) {
                            echo "New record created successfully";
                            $done = true;
                        } else {
                            echo "Error: " . $stmt->error;
                        }
                    $user = $_SESSION['username'];
                    $sql = "UPDATE users SET car='$code' WHERE email='$user'";
                    if (mysqli_query($conn, $sql)) {
                      echo "Record updated successfully";
                    } else {
                      echo "Error updating record: " . mysqli_error($conn);
                    }
                    }
                } else {
                    $error =
                        "AC Ride password incorrect (If you don't remember it log out and reset password at acsrides.com/reset-password)";
                    return include "add_car.php";
                }
            }
            return include "add_car.php";
        } elseif ($way == "add-request") {
            $addresse = "";
            $daye = "";
            $done = false;
            $passworde = "";
            $error = "";
            $errors = 0;
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if ($_POST["address"] == "") {
                    $addresse = "Please enter your street name";
                    $errors++;
                }
                if (!isset($_POST["monday"])) {
                    $monday = null;
                } else {
                    $monday = $_POST["monday"];
                }
                if (!isset($_POST["tuesday"])) {
                    $tuesday = null;
                } else {
                    $tuesday = $_POST["tuesday"];
                }
                if (!isset($_POST["wednesday"])) {
                    $wednesday = null;
                } else {
                    $wednesday = $_POST["wednesday"];
                }
                if (!isset($_POST["thursday"])) {
                    $thursday = null;
                } else {
                    $thursday = $_POST["thursday"];
                }
                if (!isset($_POST["friday"])) {
                    $friday = null;
                } else {
                    $friday = $_POST["friday"];
                }
                if (
                    $monday == null and
                    $tuesday == null and
                    $wednesday == null and
                    $thursday == null and
                    $friday == null
                ) {
                    $daye = "Please select the days you want to carpool";
                    $errors++;
                }
                if ($errors != 0) {
                    return include "req_car.php";
                }
                $email = $_SESSION["username"];
                $sql = "SELECT * FROM users WHERE email = '$email'";

                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $user = $result->fetch_assoc();
                    } else {
                        $error = "NO ACCOUNT FOUND";
                    }
                } else {
                    echo "Error: " . $conn->error;
                }
                if (
                    $user["password"] == md5($_POST["password"] . "ACRidesuser")
                ) {
                    $days = [$monday, $tuesday, $wednesday, $thursday, $friday];
                    $fdays = "";
                    foreach ($days as $day) {
                        if ($day != null) {
                            $fdays = $fdays . $day . ",";
                        }
                    }
                    $code = get_random();
                    $url = "https://maps.googleapis.com/maps/api/geocode/json?key=AIzaSyAy2rO5YJqd2aZCHdytrYqLe-ucygfKpqI&address=" . urlencode($_POST["address"]);
                    
                    $ch = curl_init();
                    
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    
                    $response = curl_exec($ch);
                    
                    if ($response !== false) {
                        $location = json_decode($response, true);
                    
                        if ($location !== null) {
                        } else {
                            echo "Error decoding JSON response.";
                        }
                    } else {
                        $error = "Please enter a valid address (enter a streetname near you if you think yours is valid)";
                        include "add_car.php";
                    }
                    
                    curl_close($ch);
                    
                    if ($location["status"] ==  'ZERO_RESULTS') {
                        $error = "Please enter a valid address (enter a street name near you if you think yours is valid)";
                        include "add_car.php";
                    }
                    $coor = $location["results"][0]["geometry"]['location']['lat'] . "," . $location["results"][0]["geometry"]['location']['lng'];
                    $address = $_POST["address"];
                    $registered = date("Y-m-d H:i:s");
                    if (isset($_POST["note"])) {
                        $note = $_POST["note"];
                    } else {
                        $note = "";
                    }
                    $interested = "";
                    $sql = "SELECT * FROM requests WHERE email = '$email'";

                    $result = $conn->query($sql);

                    if ($result) {
                        if ($result->num_rows > 0) {
                            $user = $result->fetch_assoc();
                            $sql = "DELETE FROM requests WHERE email ='$email'";
                            if ($conn->query($sql) === true) {
                                echo "Record deleted successfully";
                            } else {
                                echo "Error deleting record: " . $conn->error;
                            }
                        } else {
                            $error = "NO ACCOUNT FOUND";
                        }
                    } else {
                        echo "Error: " . $conn->error;
                    }
                    $sql = "INSERT INTO requests (days, email, address, location, code, registered, interested, note, matched)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

                    $matched = false;
                    $stmt = $conn->prepare($sql);
                    if ($stmt) {
                        $stmt->bind_param(
                            "ssssssssi",
                            $fdays,
                            $email,
                            $address,
                            $coor,
                            $code,
                            $registered,
                            $interested,
                            $note,
                            $matched
                        );
                        // Execute the statement
                        if ($stmt->execute()) {
                            echo "New record created successfully";
                            $done = true;
                        } else {
                            echo "Error: " . $stmt->error;
                        }
                        $user = $_SESSION['username'];
                        $sql = "UPDATE users SET request='$code' WHERE email='$user'";
                        if (mysqli_query($conn, $sql)) {
                          echo "Record updated successfully";
                        } else {
                          echo "Error updating record: " . mysqli_error($conn);
                        }
                    }
                } else {
                    $error =
                        "AC Ride password incorrect (If you do not remember it log out and reset password at acsrides.com/reset-password)";
                    return include "req_car.php";
                }
            }
            return include "req_car.php";
        }

    case "car":
        $remove = isset($requestParts[3]) ? $requestParts[3] : "";
        if ($remove == "remove") {
            $code = isset($requestParts[2]) ? $requestParts[2] : "";
            $sql = "SELECT * FROM cars WHERE code = '$code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $car = $result->fetch_assoc();
                    if ($car["owner"] == $_SESSION["username"]) {
                        $sql = "DELETE FROM cars WHERE code ='$code'";
                        if ($conn->query($sql) === true) {
                            echo "Record deleted successfully";
                        } else {
                            echo "Error deleting record: " . $conn->error;
                        }
                        header("Location: /dashboard");
                        die();
                    } else {
                        header("/");
                        die();
                    }
                } else {
                    $error = "NO ACCOUNT FOUND";
                }
            } else {
                echo "Error: " . $conn->error;
            }
        } else {
            $code = isset($requestParts[2]) ? $requestParts[2] : "";
            $sql = "SELECT * FROM cars WHERE code = '$code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $car = $result->fetch_assoc();
                }
            }
            $user = $car['owner'];
            $sql = "SELECT * FROM users WHERE email = '$user'";
            $result = $conn->query($sql);
            if ($result) {
                if ($result->num_rows > 0) {
                    $owner = $result->fetch_assoc();
                }
            }
            return include "car_info.php";
        }
    case "request":
        if (!isset($_SESSION["username"])) {
            header("/");
            die();
        }
        $remove = isset($requestParts[3]) ? $requestParts[3] : "";
        if ($remove == "remove") {
            $code = isset($requestParts[2]) ? $requestParts[2] : "";
            $sql = "SELECT * FROM requests WHERE code = '$code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $car = $result->fetch_assoc();
                    if ($car["email"] == $_SESSION["username"]) {
                        $sql = "DELETE FROM requests WHERE code ='$code'";
                        if ($conn->query($sql) === true) {
                            echo "Record deleted successfully";
                        } else {
                            echo "Error deleting record: " . $conn->error;
                        }
                        header("Location: /dashboard");
                        die();
                    } else {
                        header("/");
                        die();
                    }
                } else {
                    $error = "NO ACCOUNT FOUND";
                }
            } else {
                echo "Error: " . $conn->error;
            }
        } else {
            $code = isset($requestParts[2]) ? $requestParts[2] : "";
            $sql = "SELECT * FROM requests WHERE code = '$code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $request = $result->fetch_assoc();
                }
            }
            $user = $request['email'];
            $sql = "SELECT * FROM users WHERE email = '$user'";
            $result = $conn->query($sql);
            if ($result) {
                if ($result->num_rows > 0) {
                    $owner = $result->fetch_assoc();
                }
            }
            return include "req_info.php";
        }

    case "profile":
        if (!isset($_SESSION["username"])) {
            header("Location: /");
            die();
        }
        $error = "";
        $current = $_SESSION["username"];
        $person = isset($requestParts[2]) ? $requestParts[2] : $current;
        $view = isset($requestParts[3]) ? $requestParts[3] : "";
        if ($person == $current) {
            $p = "/profile";
        } else {
            $p = "/profile/$person";
        }
        $sql = "SELECT * FROM admins WHERE email = '$current'";
        $result = $conn->query($sql);

        if ($result) {
            if ($result->num_rows > 0) {
                $admin = $result->fetch_assoc();
            }
        }
        if (($person == $current or isset($admin)) and $view == "") {
            $email = $person;
            $sql = "SELECT * FROM users WHERE email = '$email'";

            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                } else {
                    $error = "not_found";
                }
            }
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if (basename($_FILES["pfp"]["name"])) {
                    $target_dir = "static/assets/pfp/";
                    $target_file =
                        $target_dir . basename($_FILES["pfp"]["name"]);
                    $uploadOk = 1;
                    $imageFileType = strtolower(
                        pathinfo($target_file, PATHINFO_EXTENSION)
                    );
                    if (isset($_POST["submit"])) {
                        try {
                            $check = getimagesize($_FILES["pfp"]["tmp_name"]);
                        } catch (Error $e) {
                            $uploadOk = 0;
                            $error = "File is not an image";
                        }
                    }
                    if (
                        $imageFileType != "jpg" &&
                        $imageFileType != "png" &&
                        $imageFileType != "jpeg" &&
                        $imageFileType != "gif"
                    ) {
                        $error = "Please use a jpg, png, jpeg, or gif file";
                        $uploadOk = 0;
                    }
                    if ($uploadOk == 1) {
                        if (!file_exists($target_dir)) {
                            $old = umask(0);
                            $mk = mkdir($target_dir, 777, true);
                            umask($old);

                            if ($mk) {
                                echo "directory created";
                            } else {
                                chmod($target_dir, 777);
                            }
                        }
                        if (
                            move_uploaded_file(
                                $_FILES["pfp"]["tmp_name"],
                                $target_file
                            )
                        ) {
                            rename(
                                $target_file,
                                "static/assets/pfp/$email.png"
                            );
                        } else {
                            $error = "Unable to upload image, try again";
                        }
                    }
                }
                $sql =
                    "UPDATE users SET fullname = ?, nickname = ?, phone = ? WHERE email = ?";
                $stmt = $conn->prepare($sql);
                if ($stmt) {
                    // Bind parameters
                    $stmt->bind_param(
                        "ssss",
                        $_POST["fullname"],
                        $_POST["nickname"],
                        $_POST["phone"],
                        $email
                    );

                    // Execute the statement
                    if ($stmt->execute()) {
                        echo "Column updated successfully";
                    } else {
                        echo "Error updating column: " . $stmt->error;
                    }
                    $sql = "SELECT * FROM users WHERE email = '$email'";

                    $result = $conn->query($sql);

                    if ($result) {
                        if ($result->num_rows > 0) {
                            $user = $result->fetch_assoc();
                        } else {
                            $error = "not_found";
                        }
                    }
                    // Close the statement
                    $stmt->close();
                } else {
                    echo "Error in preparing statement: " . $conn->error;
                }
            }
            if ($user) {
                if (file_exists("static/assets/pfp/$email.png")) {
                    $file = "static/assets/pfp/$email.png";
                } else {
                    $file = "static/person-circle.svg";
                }
            }
            $rand = rand(1, 10000);

            return include "profile_edit.php";
        } else {
            $sql = "SELECT * FROM users WHERE email = '$person'";

            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                } else {
                    $error = "not_found";
                }
            }
            if (file_exists("static/assets/pfp/$person.png")) {
                $file = "/static/assets/pfp/$person.png";
            } else {
                $file = "/static/person-circle.svg";
            }
            return include "profile.php";
        }
    case "admin":
        $user = $_SESSION["username"];
        if (!isset($user)) {
            header("Location: /");
            die();
        }
        $sql = "SELECT * FROM admins WHERE email = '$user'";
        $result = $conn->query($sql);

        if ($result) {
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
            } else {
                header("Location: /");
                die();
            }
        }
        $sql = "SELECT * FROM users ORDER BY grade";
        $user = [];
        $result = $conn->query($sql);

        while ($record = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            array_push($user, $record);
        }
        $sql = "SELECT * FROM matches";
        $matches = [];
        $result = $conn->query($sql);

        while ($record = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            array_push($matches, $record);
        }
        $num = count($user);
        $match_num = count($matches);
        $c = isset($requestParts[2]) ? $requestParts[2] : "";
        if (explode("?", $c)[0] == "users") {
            $users = $user;
            $filter = $_GET["filter"];
            if (isset($filter)) {
                $type = $_GET["type"];
                $users = [];
                foreach ($user as $u) {
                    if (str_contains(strtolower($u[$type]), strtolower($filter)) !== false) {
                        array_push($users, $u);
                    }
                }
            }
            $num = count($users);
            return include "users.php";
        } elseif (explode("?", $c)[0] == "matches") {
            $sql = "SELECT * FROM matches ORDER BY registered";
            $matches = [];
            $result = $conn->query($sql);

            while ($record = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                array_push($matches, $record);
            }
            $num = count($matches);
            $filter = isset($_GET["filter"]) ? $_GET["filter"] : null;
            if (isset($filter)) {
                $type = $_GET["type"];
                $matchs = [];
                foreach ($matches as $u) {
                    if (str_contains(strtolower($u[$type]), strtolower($filter)) !== false) {
                        array_push($matchs, $u);
                    }
                }
                $num = count($matchs);
            } else {
                $matchs = $matches;
            }
            return include 'all-cars.php';
        }
         elseif (explode("?", $c)[0] == "rideshares" and !isset($_GET['old'])) {
            $req_type = $_GET["request_type"];
            if ($req_type == "cars") {
                $sql = "SELECT * FROM cars ORDER BY registered";
                $res = [];
                $result = $conn->query($sql);

                while ($record = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                    array_push($res, $record);
                }
                $result = $res;
            } elseif ($req_type == "requests") {
                $sql = "SELECT * FROM requests ORDER BY registered";
                $res = [];
                $result = $conn->query($sql);

                while ($record = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                    array_push($res, $record);
                }
                $result = $res;
            }
            $mtching = isset($_GET["code"]) ? $_GET["code"] : null;
            $fltr = isset($_GET["filter"]) ? $_GET["filter"] : null;
            $typ = isset($_GET["type"]) ? $_GET["type"] : null;
            $type = isset($_GET["search_type"]) ? $_GET["search_type"] : null;
            $all_cars = [];
            foreach ($res as $car) {
                array_push($all_cars, [null, $car]);
            }
            $search_type = isset($_GET["search_type"]) ? $_GET["search_type"] : null;
            if (isset($fltr)) {
                $result = array();
                if ($search_type == "email") {
                    if ($req_type == "cars") {
                        foreach ($all_cars as $user) {
                            if (
                                str_contains(
                                  strtolower($user[1]["owner"]),
                                    strtolower($fltr)
                                )
                            ) {
                                array_push($result, $user);
                            }
                        }
                    } else {
                        foreach ($all_cars as $user) {
                            if (
                                str_contains(
                                  strtolower($user[1]["email"]),
                                    strtolower($fltr)
                                )
                            ) {
                                array_push($result, $user);
                            }
                        }
                    }
                } elseif ($search_type == "days") {
                    foreach ($all_cars as $user) {
                        if (
                            str_contains(
                              strtolower($user[1]["days"]),
                                strtolower($fltr)
                            )
                        ) {
                            array_push($result, $user);
                        }
                    }
                } else {
                    foreach ($all_cars as $user) {
                        if (
                            str_contains(
                                strtolower($user[1]["code"]),
                                strtolower($fltr),
                            )
                        ) {
                            array_push($result, $user);
                        }
                    }
                }
                $all_cars = $result;
                $num_cars = count($all_cars);
            }
            if (isset($mtching)) {
                if ($typ == "requests") {
                    $sql = "SELECT * FROM requests WHERE code = '$mtching'";
                    $result = $conn->query($sql);
                    if ($result) {
                        if ($result->num_rows > 0) {
                            $car2 = $result->fetch_assoc();
                        }
                    }
                } else {
                    $sql = "SELECT * FROM cars WHERE code = '$mtching'";
                    $result = $conn->query($sql);
                    if ($result) {
                        if ($result->num_rows > 0) {
                            $car2 = $result->fetch_assoc();
                        }
                    }
                }
                $car2_days = explode(",", $car2["days"]);
                $dayformattedcars = [];
                foreach ($all_cars as $car) {
                    $car_days = explode(",", $car[1]["days"]);
                    foreach ($car2_days as $day) {
                        if (in_array($day, $car2_days)) {
                            array_push($dayformattedcars, $car);
                            break;
                        }
                    }
                }
                $all_cars = [];
                foreach ($dayformattedcars as $car1) {
                    array_push($all_cars, [
                        sqrt(
                            ((floatval(explode(",", $car1[1]["location"])[0]) -
                                floatval(explode(",", $car2["location"])[0])) **
                                    2) +
                                ((floatval(
                                    explode(",", $car[1]["location"])[1]
                                ) -
                                    floatval(
                                        explode(",", $car2["location"])[1]
                                    )) **
                                        2))
                    , $car1[1]]);
                }
                function cmp($a, $b)
                {
                    return strcmp($a[0], $b[0]);
                }
                usort($all_cars, "cmp");
            }
            foreach ($all_cars as $car) {
                if ($car[1]['matched'] == true) {
                    unset($all_cars[array_search($car, $all_cars)]);
                }
            }
            $num_cars = count($all_cars);
            $cars = $all_cars;
            $num = $num_cars;
            if (!isset($num)) {
              $num = 0;
            }
            $current_user = $_SESSION["username"];
            $type = $req_type;
            $code = $mtching;
            return include "view_rideshares.php";
        } elseif (isset($_GET['old'])) {
            $old_code = $_GET['old'];
            $typ = $_GET['type'];
            $current_code = $_GET['code'];
            $distance = $_GET['distance'];
            if ($typ == 'requests') {
                $sql = "SELECT * FROM requests WHERE code = '$old_code'";
                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $this_request = $result->fetch_assoc();
                    } else {
                        // header("Location: /");
                        // die();
                    }
                }
                $sql = "SELECT * FROM users WHERE request = '$old_code'";
                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $request_user = $result->fetch_assoc();
                    } else {
                        // header("Location: /");
                        // die();
                    }
                }
                $sql = "SELECT * FROM cars WHERE code = '$current_code'";
                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $this_car = $result->fetch_assoc();
                    } else {
                        // header("Location: /");
                        // die();
                    }
                }
                $sql = "SELECT * FROM users WHERE car = '$current_code'";
                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $car_user = $result->fetch_assoc();
                    } else {
                        // header("Location: /");
                        // die();
                    }
                }
            } else {
                $sql = "SELECT * FROM requests WHERE code = '$current_code'";
                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $this_request = $result->fetch_assoc();
                    } else {
                        // header("Location: /");
                        // die();
                    }
                }
                $sql = "SELECT * FROM users WHERE request = '$current_code'";
                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $request_user = $result->fetch_assoc();
                    } else {
                        // header("Location: /");
                        // die();
                    }
                }
                $sql = "SELECT * FROM cars WHERE code = '$old_code'";
                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $this_car = $result->fetch_assoc();
                    } else {
                        // header("Location: /");
                        // die();
                    }
                }
                $sql = "SELECT * FROM users WHERE car = '$old_code'";
                $result = $conn->query($sql);

                if ($result) {
                    if ($result->num_rows > 0) {
                        $car_user = $result->fetch_assoc();
                    } else {
                        // header("Location: /");
                        // die();
                    }
                }
            }
            $car_email = $car_user['email'];
            if (file_exists("static/assets/pfp/$car_email.png")) {
                    $car_profile = "/static/assets/pfp/$car_email.png";
                } else {
                    $car_profile = "/static/person-circle.svg";
                }
            $request_email = $request_user['email'];
            if (file_exists("static/assets/pfp/$request_email.png")) {
                $request_profile = "/static/assets/pfp/$request_email.png";
            } else {
                $request_profile = "/static/person-circle.svg";
            }
            return include 'matching.php';
        }
        return include "admin.php";
    case 'about':
        return include 'about.php';
    case 'contact-us':
        return include 'contact.php';
    case 'matching':
        $user = $_SESSION["username"];
        if (!isset($user)) {
            header("Location: /");
            die();
        }
        $typ = $_GET['type'];
        $current_code = $_GET['code'];
        $old_code = $_GET['old'];
        if ($typ == 'requests') {
            $sql = "SELECT * FROM requests WHERE code = '$old_code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $this_request = $result->fetch_assoc();
                } else {
                    // header("Location: /");
                    // die();
                }
            }
            $sql = "SELECT * FROM users WHERE request = '$old_code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $request_user = $result->fetch_assoc();
                } else {
                    // header("Location: /");
                    // die();
                }
            }
            $sql = "SELECT * FROM cars WHERE code = '$current_code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $this_car = $result->fetch_assoc();
                } else {
                    // header("Location: /");
                    // die();
                }
            }
            $sql = "SELECT * FROM users WHERE car = '$current_code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $car_user = $result->fetch_assoc();
                } else {
                    // header("Location: /");
                    // die();
                }
            }
        } else {
            $sql = "SELECT * FROM requests WHERE code = '$current_code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $this_request = $result->fetch_assoc();
                } else {
                    // header("Location: /");
                    // die();
                }
            }
            $sql = "SELECT * FROM users WHERE request = '$current_code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $request_user = $result->fetch_assoc();
                } else {
                    // header("Location: /");
                    // die();
                }
            }
            $sql = "SELECT * FROM cars WHERE code = '$old_code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $this_car = $result->fetch_assoc();
                } else {
                    // header("Location: /");
                    // die();
                }
            }
            $sql = "SELECT * FROM users WHERE car = '$old_code'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows > 0) {
                    $car_user = $result->fetch_assoc();
                } else {
                    // header("Location: /");
                    // die();
                }
            }
        }
        $day = [];
        $car_days = explode(",", $this_car['days']);
        $request_days = explode (",", $this_request['days']);
        foreach($car_days as $days) {
            foreach($request_days as $d) {
                if ($days == $d) {
                    array_push($day, $d);
                }
            }
        }
        $sql = "INSERT INTO matches (days, car_user, car, admin, request, request_user, code, registered, note)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $match_code = get_random();
        $time = $registered = date("Y-m-d H:i:s");
        $stmt = $conn->prepare($sql);
        if (isset($car_user) and isset($this_car) and isset($request_user) and isset($this_request)){
        if ($stmt) {
            $stmt->bind_param(
                "sssssssss",
                $days,
                $car_user['email'],
                $this_car['code'],
                $_SESSION['username'],
                $this_request['code'],
                $request_user['email'],
                $match_code,
                $time,
                $_GET['note']
            );
        } }
        if ($stmt->execute()) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $stmt->error;
        }
        $sql = "INSERT INTO notifications (email, name, body, code, time)
        VALUES (?, ?, ?, ?, ?)";
        $code = get_random();
        $time = $registered = date("H:i d/m/Y");
        $stmt = $conn->prepare($sql);
        $body = "We have found a rideshare buddy for you! For more information check <a href='/matches/$match_code'>the RideShare</a>. Please contact them as soon as possible. If you need help please email us at acrides.help@gmail.com";
        if (isset($car_user) and isset($this_car) and isset($request_user) and isset($this_request)){
        if ($stmt) {
            $stmt->bind_param(
                "sssss",
                $car_user['email'],
                $car_user['fullname'],
                $body,
                $code,
                $time,
            );
        } }
        if ($stmt->execute()) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $stmt->error;
        }
        $sql = "INSERT INTO notifications (email, name, body, code, time)
        VALUES (?, ?, ?, ?, ?)";
        $code = get_random();
        $time = $registered = date("H:i d/m/Y");
        $stmt = $conn->prepare($sql);
        if (isset($car_user) and isset($this_car) and isset($request_user) and isset($this_request)){
        if ($stmt) {
            $stmt->bind_param(
                "sssss",
                $request_user['email'],
                $request_user['fullname'],
                $body,
                $code,
                $time,
            );
        } }
        if ($stmt->execute()) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $stmt->error;
        }
        $sql = "INSERT INTO set_requests (days, email, address, location, code, registered, interested, note)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param(
                "ssssssss",
                $this_request['days'],
                $this_request['email'],
                $this_request['address'],
                $this_request['location'],
                $this_request['code'],
                $this_request['registered'],
                $this_request['interested'],
                $this_request['note']
            );
        } 
        if ($stmt->execute()) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $stmt->error;
        }
        $sql = "INSERT INTO set_cars (days, owner, address, location, code, registered, interested, note)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param(
                "ssssssss",
                $this_car['days'],
                $this_car['owner'],
                $this_car['address'],
                $this_car['location'],
                $this_car['code'],
                $this_car['registered'],
                $this_car['interested'],
                $this_car['note']
            );
        } 
        if ($stmt->execute()) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $stmt->error;
        }
        $sql = "UPDATE cars SET matched = ? WHERE code = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            // Bind parameters
            $yes = true;
            $stmt->bind_param("is", $yes, $this_car['code']);

            // Execute the statement
            if ($stmt->execute()) {
                echo "Column updated successfully";
            } else {
                echo "Error updating column: " . $stmt->error;
            }
            $stmt->close();
        }
        $sql = "UPDATE requests SET matched = ? WHERE code = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            // Bind parameters
            $yes = true;
            $stmt->bind_param("is", $yes, $this_request['code']);

            // Execute the statement
            if ($stmt->execute()) {
                echo "Column updated successfully";
            } else {
                echo "Error updating column: " . $stmt->error;
            }

                    // Close the statement
                    $stmt->close();
        }
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = "acrides.help@gmail.com";
        $mail->Password = "hinh kxao ccjx uxgw";
        $mail->SMTPSecure = "ssl";
        $mail->Port = 465;
        $mail->isHTML(true);
        $mail->AddAddress($car_user['email'], $car_user['fullname']);
        $mail->AddAddress($request_user['email'], $request_user['fullname']);
        $mail->Subject = "We have found a RideShare buddy for you!";
        $mail->Body = "We have found a rideshare buddy for you!<br><br>Hello AC Rides user!<br><br>We have found a rideshare buddy for you, for more information please check your notifications and press the match hyperlink (acsrides.com/dashboard)";
        $mail->send();
        $sent = true;
        echo 'Match created';
        sleep(5);
        header('Location: /admin');
        die();
    case 'matches':
        if (!isset($_SESSION['username'])) {
            header('Location: /');
            die();
        }
        $code = isset($requestParts[2]) ? $requestParts[2] : "";
        $sql = "SELECT * FROM matches WHERE code = '$code'";
        $result = $conn->query($sql);

        if ($result) {
            if ($result->num_rows > 0) {
                $match = $result->fetch_assoc();
            } else {
                header("Location: 404");
                die();
            }
        }
        $car_user = $match['car_user'];
        $car_code = $match['car'];
        $request_user = $match['request_user'];
        $request_code = $match['request'];
        $sql = "SELECT * FROM set_cars WHERE code = '$car_code'";
        $result = $conn->query($sql);

        if ($result) {
            if ($result->num_rows > 0) {
                $this_car = $result->fetch_assoc();
            } else {
                header("Location: 404");
                die();
            }
        }
        $sql = "SELECT * FROM set_requests WHERE code = '$request_code'";
        $result = $conn->query($sql);

        if ($result) {
            if ($result->num_rows > 0) {
                $this_request = $result->fetch_assoc();
            } else {
                header("Location: 404");
                die();
            }
        }
        $sql = "SELECT * FROM users WHERE email = '$car_user'";
        $result = $conn->query($sql);

        if ($result) {
            if ($result->num_rows > 0) {
                $car_user = $result->fetch_assoc();
            } else {
                header("Location: 404");
                die();
            }
        }
        $sql = "SELECT * FROM users WHERE email = '$request_user'";
        $result = $conn->query($sql);

        if ($result) {
            if ($result->num_rows > 0) {
                $request_user = $result->fetch_assoc();
            } else {
                header("Location: 404");
                die();
            }
        }
        $distance = $match['distance'];
        $note = $match['note'];
        $car_email = $car_user['email'];
            if (file_exists("static/assets/pfp/$car_email.png")) {
                    $car_profile = "/static/assets/pfp/$car_email.png";
                } else {
                    $car_profile = "/static/person-circle.svg";
                }
            $request_email = $request_user['email'];
            if (file_exists("static/assets/pfp/$request_email.png")) {
                $request_profile = "/static/assets/pfp/$request_email.png";
            } else {
                $request_profile = "/static/person-circle.svg";
            }
        return include "view_match.php";

    default:
        http_response_code(404);
        return include "error.php";
}
?>
