<?php
    $conn = new mysqli(
        "localhost",
        "u654450900_unityf",
        "Unityf1!",
        "u654450900_unity"
    );
    
date_default_timezone_set("Asia/Bangkok");
    session_start();
    $user = $_SESSION['username'];
    $result = $conn->query("SELECT * FROM users WHERE phone = '$user'");
    if ($result) {
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
        } else {
            echo '{"success": "false", "message": "user not found"}';
            return 0;
        }
      }
    $data = [];
    $prds = "";
    $prods = 0;
    $order_list = [];
    $products = explode(",", $_SESSION['product']);
    foreach($products as $prod) {
      $product = explode("-", $prod);
      $result = $conn->query("SELECT * FROM products WHERE nama = '$product[0]'");
      if ($result) {
        if ($result->num_rows > 0) {
            $produc = $result->fetch_assoc();
            $prds = $prds . explode(",", $produc['size'])[abs(intval($product[1])-count(explode(',',$produc['harga']))+1)] . " - " . $produc['nama'] . " $%" . $product[2] . ", ";
            if(count(explode(",", $produc['size'])) == 1) {
                $q = "";
            } else {
                $q = explode(",", $produc['size'])[abs(intval($product[1])-count(explode(',',$produc['harga']))+1)] . " - ";
            }
            $order_list[] = [
                "name" =>  $q . $produc['nama'],
                "price" => intval(explode(",", $produc['harga'])[abs(intval($product[1])-count(explode(',',$produc['harga']))+1)]),
                "quantity" => $product[2],
                "subtotal" => intval(str_replace(".", "", intval(explode(',',$produc['harga'])[abs(intval($product[1])-count(explode(',',$produc['harga']))+1)]) * $product[2])),
                "product_url" => "https://unity.acsrides.com/buy/" . str_replace(" ", "-", $produc['nama']),
                "image_url" => "https://unity.acsrides.com/products/" . explode(",",$produc['image'])[0] . ".png"
            ];
        } 
      }
      $prods += intval(explode(',',$produc['harga'])[abs(intval($product[1])-count(explode(',',$produc['harga']))+1)]) * intval($product[2]);    
    }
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
    $apiKey       = '7OnJuMatdZA97R1uIWFisk48D7QPbqHebu0kWrPG';
    $privateKey   = 'wlsAE-wsM6A-Gui5c-gI7ec-b10Xh';
    $merchantCode = 'T30491';
    $merchantRef  = get_random();
    $amount       = $prods;
    $method = $_GET['method'];
    $email = $user['email'];
    $phone = $user['phone'];
    $nama = $user['nama'];

    $data = [
        'method'         => $method,
        'merchant_ref'   => $merchantRef,
        'amount'         => $amount,
        'customer_name'  => $nama,
        'customer_email' => $email,
        'customer_phone' => $phone,
        'return_url'     => "https://unity.acsrides.com/pilih-pembayaran",
        'order_items'    => $order_list,
        'expired_time' => (time() + (1 * 60 * 60)),
        'signature'    => hash_hmac('sha256', $merchantCode.$merchantRef.$amount, $privateKey)
    ];
    
    $curl = curl_init();
    
    curl_setopt_array($curl, [
        CURLOPT_FRESH_CONNECT  => true,
        CURLOPT_URL            => 'https://tripay.co.id/api/transaction/create',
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
    $r = json_decode($r, true);
    if ($r['success'] == true) {
        [$id, $ref, $status, $user, $time, $expires] = [$r['data']['merchant_ref'], $r['data']['reference'], $r['data']['status'], $phone, date("Y-m-d H:i:s"), $r['data']['expired_time']];
        try {
            $sql = "DELETE FROM tbl_invoices WHERE user = ? AND status = ?";
            $st = "UNPAID";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param(
                    "ss",
                    $user,
                    $st
                );
                $stmt->execute();
                $stmt->close();
            }
        } catch (Exception $e) {
            
        }
        $sql = "INSERT INTO tbl_invoices (tid, tripay_reference, status, user, created, payment_method, total_amount, expires, product)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param(
                    "sssssssss",
                    $id,
                    $ref,
                    $status,
                    $user,
                    $time,
                    $method,
                    $amount,
                    $expires,
                    $prds
                    
                );
                $stmt->execute();
                $stmt->close();
            }
        echo '{"success": "true", "code": "' . $r['data']['merchant_ref'] .'"}';
    } else {
        echo '{"success": "false", "error": "' . $r['message'] . '"}';
    }
    $conn->close();
    ?>