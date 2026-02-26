<?php
    $conn = new mysqli(
        "localhost",
        "u654450900_unityf",
        "Unityf1!",
        "u654450900_unity"
    );
    
date_default_timezone_set("Asia/Bangkok");
    session_start(); 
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
    $method = $_GET['method'];
    $amount = intval($_GET['harga']);
    $email = "battusainew@gmail.com";
    $phone = $_GET['nohp'];
    $nama = $_GET['name'];

    $data = [
        'method'         => $method,
        'merchant_ref'   => $merchantRef,
        'amount'         => $amount,
        'customer_name'  => $nama,
        'customer_email' => $email,
        'customer_phone' => $phone,
        'return_url'     => "https://unity.acsrides.com/pilih-pembayaran",
        'order_items'    => [[
                        'name' => 'Custom Payment',
                        'price' => $amount,
                        'quantity' => 1,
                        'product_url' => 'https://unity.acsrides.com/payments/QRIS2.png',
                        'image_url' => 'https://unity.acsrides.com/payments/QRIS2.png'
                            ]],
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
            $sql = "DELETE FROM tbl_invoices WHERE user = ?";

            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param(
                    "s",
                    $user
                );
                $stmt->execute();
                $stmt->close();
            }
        } catch (Exception $e) {
            
        }
        $prds = $_GET['produk'];
        $note = "Direct Payment - " . $_GET['name'];
        $sql = "INSERT INTO tbl_invoices (tid, tripay_reference, status, user, created, payment_method, total_amount, expires, product, note)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param(
                    "ssssssssss",
                    $id,
                    $ref,
                    $status,
                    $user,
                    $time,
                    $method,
                    $amount,
                    $expires,
                    $prds,
                    $note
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