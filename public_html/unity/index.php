<?php
$request = explode("?", $_SERVER["REQUEST_URI"])[0];
$requestParts = array_filter(explode("/", $request));
$action = isset($requestParts[1]) ? $requestParts[1] : "";
$conn = new mysqli(
    "localhost",
    "u654450900_unityf",
    "Unityf1!",
    "u654450900_unity"
);
if ($conn->connect_error) {
    die("" . $conn->connect_error);
}
session_start();
date_default_timezone_set("Asia/Bangkok");
function isMobile() {
    return preg_match('/Mobile|Android|iPhone|iPod|BlackBerry|Windows Phone/i', $_SERVER['HTTP_USER_AGENT']);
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
if(isset($_POST['masuk']) && !isset($_SESSION['username'])) {
    if ($_POST['masuk'] == "Log in") {
        $phone = $_POST['phone'];
        $password = md5($_POST["password"] . "Unity123");
        $sql = "SELECT * FROM users WHERE phone = '$phone'";
        $result = $conn->query($sql);
        if ($result) {
            if ($result->num_rows > 0) {
                $data = $result->fetch_assoc();
                if ($data['password'] == $password) {
                    $_SESSION['username'] = $phone;
                } else {
                    $error = 'masuk';
                    $masuk_error = 'Password Salah';
                }
            } else {
                $error = 'masuk';
                $masuk_error = "Akun Tidak Ditemukan";
            }
        }
    } elseif ($_POST['masuk'] == "Sign up") {
        try {
            $phone = $_POST["phone"];
            $password = md5($_POST["password"] . "Unity123");
            $pw_code = get_random();
            // $kelas = $_POST['kelas'];
            $kelas = "7.1";
            $nama = $_POST['nama'];
            $email = $_POST['email'];
            $apiKey       = 'DEV-seedIcT5kCevj6U8gBMiGandhuef0EcFUAuDQrq6';
            $privateKey   = 'mJ42O-hBJ9G-G9YkB-oJBG4-saQlU';
            $merchantCode = 'T30510';
            $merchantRef  = get_random();
            $amount       = 1;
            $method = "SHOPEEPAY";
        
            $data = [
                'method'         => $method,
                'merchant_ref'   => $merchantRef,
                'amount'         => $amount,
                'customer_name'  => $nama,
                'customer_email' => $email,
                'customer_phone' => $phone,
                'order_items'    => [[
                "name" => "Unity Tee",
                "price" => 5000,
                "quantity" => 19,
                "subtotal" => 10000,
                "product_url" => "https://unity.acsrides.com/buy/Unity-Tee",
                "image_url" => "https://unity.acsrides.com/products/Unity Tee1.png"
            ]],
                'expired_time' => (time() + (15 * 60 * 60)),
                'signature'    => hash_hmac('sha256', $merchantCode.$merchantRef.$amount, $privateKey)
            ];
            $curl = curl_init();
    
    curl_setopt_array($curl, [
        CURLOPT_FRESH_CONNECT  => true,
        CURLOPT_URL            => 'https://tripay.co.id/api-sandbox/transaction/create',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => false,
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
        CURLOPT_FAILONERROR    => false,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($data),
        CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
    ]);
    
    $response = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);
    $r = empty($error) ? $response : $error;
    $r = json_decode($r);
            if (!($r->message == "Invalid customer email")) { 
        if (!($r->message == "Invalid customer phone")) {
            
            $sql = "INSERT INTO users (phone, password, pwcode, kelas, nama, email)
            VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param(
                    "ssssss",
                    $phone,
                    $password,
                    $pw_code,
                    $kelas,
                    $nama,
                    $email
                );
                $stmt->execute();
                $stmt->close();
            }
            $sql = "INSERT INTO keranjang (user, barang)
            VALUES (?, ?)";
            $barang = "";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param(
                    "ss",
                    $phone,
                    $barang
                );
                $stmt->execute();
                $stmt->close();
            }
            $_SESSION['username'] = $phone;
        } else {
            $error = 'daftar';
            $daftar_error = 'Nomor HP Tidak Valid';
        }
        } else {
            $error = 'daftar';
            $daftar_error = "Email tidak valid";
        }
        } catch (mysqli_sql_exception $e) {
            $error = 'daftar';
            $daftar_error = "Akun Sudah Dibuat dengan Nomor HP atau Email tersebut";
        }
        
    }
}
switch ($action) {

    case "deploy":
        if (
            mysqli_num_rows(mysqli_query($conn, "SHOW TABLES LIKE 'users'")) ==
            0
        ) {
            $users = "CREATE TABLE users ( 
            id INTEGER NOT NULL AUTO_INCREMENT, 
            phone TEXT NOT NULL, 
            password TEXT NOT NULL, 
            pwcode TEXT NOT NULL,
            kelas TEXT NOT NULL,
            nama TEXT NOT NULL,
            email TEXT NOT NULL,
            time TEXT,
            PRIMARY KEY (id), UNIQUE (phone), UNIQUE (email)
        )";
            if (mysqli_query($conn, $users)) {
                echo "Table users created successfully";
            } else {
                echo "Error creating table: " . mysqli_error($conn);
            }
        }
        if (
            mysqli_num_rows(mysqli_query($conn, "SHOW TABLES LIKE 'products'")) ==
            0
        ) {
            $users = "CREATE TABLE products ( 
            id INTEGER NOT NULL AUTO_INCREMENT, 
            nama TEXT NOT NULL, 
            harga TEXT NOT NULL, 
            image TEXT NOT NULL,
            type TEXT NOT NULL,
            PRIMARY KEY (id)
        )";
            if (mysqli_query($conn, $users)) {
                echo "Table products created successfully";
            } else {
                echo "Error creating table: " . mysqli_error($conn);
            }
        }
        if (
            mysqli_num_rows(mysqli_query($conn, "SHOW TABLES LIKE 'keranjang'")) ==
            0
        ) {
            $users = "CREATE TABLE keranjang ( 
            id INTEGER NOT NULL AUTO_INCREMENT, 
            user TEXT NOT NULL, 
            barang TEXT, 
            PRIMARY KEY (id)
        )";
            if (mysqli_query($conn, $users)) {
                echo "Table keranjang created successfully";
            } else {
                echo "Error creating table: " . mysqli_error($conn);
            }
        }
        if (
            mysqli_num_rows(mysqli_query($conn, "SHOW TABLES LIKE 'tbl_invoices'")) ==
            0
        ) {
            $users = "CREATE TABLE tbl_invoices ( 
            id INTEGER NOT NULL AUTO_INCREMENT, 
            tid TEXT NOT NULL UNIQUE, 
            tripay_reference TEXT NOT NULL, 
            status TEXT, 
            product TEXT,
            user TEXT,
            created TEXT,
            expires TEXT NOT NULL,
            payment_method TEXT,
            total_amount TEXT,
            paid_at TEXT,
            note TEXT,
            PRIMARY KEY (id)
        )";
            if (mysqli_query($conn, $users)) {
                echo "Table tbl_invoices created successfully";
            } else {
                echo "Error creating table: " . mysqli_error($conn);
            }
        }
        header("Location: /");
        die();

    case "":
        $sql = "SELECT * FROM products ORDER BY id";
        $result = $conn->query($sql);
        $data = [];

        while ($record = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            array_push($data, $record);
        }
        return include ("m-home.php");

    case "buy":
        $prod = str_replace("-", " ", $requestParts[2]);
        $sql = "SELECT * FROM products WHERE nama = '$prod'";
        $result = $conn->query($sql);
        if ($result) {
            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
                $prices = explode(",", $product['harga']);
                $sizes = explode(",", $product['size']);
            } 
            else {
                header("Location: /404");
                die();
            }
        }
        if (isset($_SESSION['username'])) {
        $cur = $_SESSION['username'];
        $sql = "SELECT * FROM keranjang WHERE user = '$cur'";
        $result = $conn->query($sql);
        if ($result) {
            if ($result->num_rows > 0) {
                $ker = $result->fetch_assoc();
                if(str_contains($ker['barang'], $prod)) {
                    $added = true;
                } else {
                    $added = false;
                }
            } 
        }
    } else {
        $added = false;
    }
        return include ("m-buy.php");
    case "urlcb-xxxxxxxxxxxxxxxxxxxxxxxxxxx":
        // $whitelist = ["95.111.200.230", "2a04:3543:1000:2310:ac92:4cff:fe87:63f9"];
        // if(!in_array($_SERVER['REMOTE_ADDR'], $whitelist)) {
        //     header("Location: /");
        //     die();
        // }
    // Ambil data JSON
    $json = file_get_contents('php://input');
    // Ambil callback signature
    $callbackSignature = isset($_SERVER['HTTP_X_CALLBACK_SIGNATURE'])
        ? $_SERVER['HTTP_X_CALLBACK_SIGNATURE']
        : '';

    // Isi dengan private key anda
    $privateKey = 'wlsAE-wsM6A-Gui5c-gI7ec-b10Xh';

    // Generate signature untuk dicocokkan dengan X-Callback-Signature
    $signature = hash_hmac('sha256', $json, $privateKey);
    // Validasi signature
    if ($callbackSignature !== $signature) {
        exit(json_encode([
            'success' => false,
            'message' => 'Invalid signature',
        ]));
    }

    $data = json_decode($json);

    if (JSON_ERROR_NONE !== json_last_error()) {
        exit(json_encode([
            'success' => false,
            'message' => 'Invalid data sent by payment gateway',
        ]));
    }

    // Hentikan proses jika callback event-nya bukan payment_status
    if ('payment_status' !== $_SERVER['HTTP_X_CALLBACK_EVENT']) {
        exit(json_encode([
            'success' => false,
            'message' => 'Unrecognized callback event: ' . $_SERVER['HTTP_X_CALLBACK_EVENT'],
        ]));
    }

    $invoiceId = $conn->real_escape_string($data->merchant_ref);
    $tripayReference = $conn->real_escape_string($data->reference);
    $status = strtoupper((string) $data->status);
    if ($data->is_closed_payment === 1) {
        $result = $conn->query("SELECT * FROM tbl_invoices WHERE tid = '{$invoiceId}' AND tripay_reference = '{$tripayReference}' AND status = 'UNPAID' LIMIT 1");
        if (! $result) {
            exit(json_encode([
                'success' => false,
                'message' => 'Invoice not found or already paid: ' . $invoiceId,
            ]));
        }
        while ($invoice = $result->fetch_object()) {
            switch ($status) {
                
                // handle status PAID
                case 'PAID':
                    $time = date("Y-m-d H:i:s");
                    if (! $conn->query("UPDATE tbl_invoices SET status = 'PAID' WHERE id = {$invoice->id}")) {
                        exit(json_encode([
                            'success' => false,
                            'message' => $conn->error,
                        ]));
                    }
                    break;

                // handle status EXPIRED
                case 'EXPIRED':
                    if (! $conn->query("UPDATE tbl_invoices SET status = 'EXPIRED' WHERE id = {$invoice->id}")) {
                        exit(json_encode([
                            'success' => false,
                            'message' => $conn->error,
                        ]));
                    }
                    break;

                // handle status FAILED
                case 'FAILED':
                    if (! $conn->query("UPDATE tbl_invoices SET status = 'FAILED' WHERE id = {$invoice->id}")) {
                        exit(json_encode([
                            'success' => false,
                            'message' => $conn->error,
                        ]));
                    }
                    break;

                default:
                    exit(json_encode([
                        'success' => false,
                        'message' => 'Unrecognized payment status',
                    ]));
            }

            exit(json_encode(['success' => true]));
        }
    }
    case "logout":
        session_destroy();
        header("Location: /");
        die();
    case "keranjang":
        return include "keranjang.php";
    case "search":
        return include 'search.php';
    case "payment":
        if(!isset($_SESSION['username'])) {
            header('Location: /');
            die();
        }
        return include 'payment.php';
    case 'pilih-pembayaran':
        if(!isset($_SESSION['username'])) {
            header('Location: /');
            die();
        }
          $apiKey = '7OnJuMatdZA97R1uIWFisk48D7QPbqHebu0kWrPG';

        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_FRESH_CONNECT  => true,
        CURLOPT_URL            => 'https://tripay.co.id/api/merchant/payment-channel',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => false,
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
        CURLOPT_FAILONERROR    => false,
        CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
        ));

        $response = json_decode(curl_exec($curl), true);
        $errorr = curl_error($curl);
        curl_close($curl);
        $max = [
            "MYBVA"       => 10000000,
            "PERMATAVA"   => 10000000,
            "BNIVA"       => 10000000,
            "BRIVA"       => 10000000,
            "MANDIRIVA"   => 10000000,
            "BCAVA"       => 10000000,
            "MUAMALATVA"  => 10000000,
            "CIMBVA"      => 10000000,
            "BSIVA"       => 10000000,
            "OCBCVA"      => 10000000,
            "DANAMONVA"  => 10000000,
            "OTHERBANKVA" => 10000000,
            "ALFAMART"    => 2500000,
            "INDOMARET"   => 2500000,
            "ALFAMIDI"    => 2500000,
            "OVO"         => 10000000,
            "QRIS"        => 5000000,
            "QRISC"       => 5000000,
            "QRIS2"       => 5000000,
            "FUND"        => 10000000,
            "SHOPEEPAY"   => 10000000,
            "DANA"   => 10000000,
            "QRIS_SHOPEEPAY" => 5000000,
            ];
        $prods = 0;
        if (!isset($_SESSION['product'])){
            header('Location: /');
            die();
        }
        $products = explode(",", $_SESSION['product']);
        foreach($products as $prod) {
          $product = explode("-", $prod);
          $result = $conn->query("SELECT * FROM products WHERE nama = '$product[0]'");
          if ($result) {
            if ($result->num_rows > 0) {
                $produc = $result->fetch_assoc();
            } 
          }
          $prods += intval(explode(',',$produc['harga'])[abs(intval($product[1])-count(explode(',',$produc['harga']))+1)]) * $product[2];
        }
        return include 'pilih-payment.php';
    
    case 'reset-password':
        $code = isset($requestParts[2]) ? $requestParts[2] : "";
        if ($code == '') {
            header('Location: /');
            die();
        }
        $sql = "SELECT * FROM users WHERE pwcode = '$code'";
        $result = $conn->query($sql);
        if ($result) {
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
            } else {
                echo 'Kode tidak ditemukan';
                return 0;
            }
        
        $dateString1 = date($user["time"]);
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
                echo 'link sudah expired';
            } else {
                return include 'change-pw.php';
            }
        }
    case 'pay':
        $code = isset($requestParts[2]) ? $requestParts[2] : "";
        $sql = "SELECT * FROM tbl_invoices WHERE tid = '$code'";
        $result = $conn->query($sql);
        if ($result) {
            if ($result->num_rows > 0) {
                $data = $result->fetch_assoc();
            } else {
                header('Location: /pilih-pembayaran');
                die();
            }
        }
        if($data['status'] == "UNPAID"){
            header('Location: https://tripay.co.id/checkout/' . $data['tripay_reference']);
            die();
        } elseif ($data['status'] == "EXPIRED") {
            header('Location: /pilih-pembayaran');
            die();
        }
    case 'transaksi':
        if(!isset($_SESSION['username'])) {
            header('Location: /');
            die();
        }
        $code = isset($requestParts[2]) ? $requestParts[2] : "";
        if($code == ""){
            return include 'transaksi.php';
        } else {
            $sql = "SELECT * FROM tbl_invoices WHERE tripay_reference = '$code'";
            $result = $conn->query($sql);
            if ($result) {
            if ($result->num_rows > 0) {
                $products = $result->fetch_assoc();
                if ($products['status'] == "PAID" and $products['user'] == $_SESSION['username']) {
                    return include "transaksi-p.php";
                }
            }
            return include "404.php";
            }
        }
    case 'asdkjhaiwlgdoayisdvwalyvaisdw':
        $code = isset($requestParts[2]) ? $requestParts[2] : "";
        if($code != "Unity-Tee") {
            header("Location: /");
            die();
        }
          $apiKey = '7OnJuMatdZA97R1uIWFisk48D7QPbqHebu0kWrPG';

        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_FRESH_CONNECT  => true,
        CURLOPT_URL            => 'https://tripay.co.id/api/merchant/payment-channel',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => false,
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
        CURLOPT_FAILONERROR    => false,
        CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
        ));

        $response = json_decode(curl_exec($curl), true);
        $errorr = curl_error($curl);
        curl_close($curl);
        $max = [
            "MYBVA"       => 10000000,
            "PERMATAVA"   => 10000000,
            "BNIVA"       => 10000000,
            "BRIVA"       => 10000000,
            "MANDIRIVA"   => 10000000,
            "BCAVA"       => 10000000,
            "MUAMALATVA"  => 10000000,
            "CIMBVA"      => 10000000,
            "BSIVA"       => 10000000,
            "OCBCVA"      => 10000000,
            "DANAMONVA"  => 10000000,
            "OTHERBANKVA" => 10000000,
            "ALFAMART"    => 2500000,
            "INDOMARET"   => 2500000,
            "ALFAMIDI"    => 2500000,
            "OVO"         => 10000000,
            "QRIS"        => 5000000,
            "QRISC"       => 5000000,
            "QRIS2"       => 5000000,
            "FUND"        => 10000000,
            "SHOPEEPAY"   => 10000000,
            "DANA"   => 10000000,
            "QRIS_SHOPEEPAY" => 5000000,
            ];
            $prods = 10000;
        return include 'create-pembayaran.php';
    case '404':
        return include "404.php";
    default:
        header("Location: /404");
        die();
}

?>
