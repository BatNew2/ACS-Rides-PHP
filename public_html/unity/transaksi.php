<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/ico" href="/unity-small.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksimu - Unity</title>
    <link href='/styles.css' rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@600&display=swap" rel="stylesheet">
  </head>
<body>

</div>
    <?php 
    include 'header.php'
  ?>
<div class='body-div' 
  <?php
  if(!isMobile()) {
    echo "style='border-right: solid 1px #e2e3e5; border-left: solid 1px #e2e3e5;'";
  }
  ?>>
    <br>
    <div class='div-kiri'>
                <h1>Transaksimu</h1>
        <br>
<?php
        if(!isset($_SESSION['username'])) {
            header('Location: /');
            die();
        } else {
            $user = $_SESSION['username'];
            echo "<input type='hidden' id='logged' value='$user'>";
        }
        $data = [];
        $result = $conn->query("SELECT * FROM tbl_invoices WHERE user = '$user' AND status ='PAID'");
          while ($record = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            array_push($data, $record);
        }
        foreach($data as $product) {
            $n = trim(explode("$%", explode("-", explode("," ,$product['product'])[0])[1])[0]);
        $sql = "SELECT * FROM products WHERE nama = '$n'";
        $result = $conn->query($sql);
        if ($result) {
            if ($result->num_rows > 0) {
                $produc = $result->fetch_assoc();
            } 
        }
        $c = count(explode(",", $product['product']))-2;
          echo
        '
        <button class="not-button" style="height: 100%" onclick="redirect(' . "'" . $product['tripay_reference'] . "'" .')"><div class="card productCard" style="margin-bottom: 0.5%;">
        <hr style="margin:0">
            <div class="inline product h-100" style="max-height: 130px;">
                <img src="/products/'. explode(",",$produc['image'])[0] .'.png" class="keranjangimage" width="25%" style="object-fit: contain">
                <div class="w-100 div-kiri">';
                if ($c != 0) {
                    echo '<h6 class="rsd prodName" style="margin-top: 3%; opacity: 70%;">+' . $c .' barang lainnya</h6>';
                } else {
                    echo '<br>';
                }
                    echo '
                    <h6>Dibeli pada: ' . $product['paid_at'] .'</h6>
                    <div class="inline">
                    <h4 class="rsd">Total:</h4>
                    <h4 class="rsd  price">' . $product['total_amount'] .'</h4>
                    </div>
                    <div class="inline w-100h h-25" style="max-height: 50px">
                    </div>
                </div>
            </div>
        </div>
            </button>';
        }
        ?>
        
  </button>
  <br><br><br><br><br><br><br><br>
</div>
        </div>
    </div>
        <script>
            function redirect(url) {
                window.location.href = "transaksi/" + url;
            }
        </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>