<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/ico" href="/unity-small.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Unity</title>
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
                <h1>Transaksi</h1>
        <br>
<?php
        if(!isset($_SESSION['username'])) {
            header('Location: /');
            die();
        } else {
            $user = $_SESSION['username'];
            echo "<input type='hidden' id='logged' value='$user'>";
            $product = $products['product'];
            $products = explode(", ", $product);
            array_pop($products);
            $n_products = [];
            foreach($products as $p) {
                $n_products[] = explode(" $%",explode("- ", $p)[1])[0] . "-" . explode(" -", $p)[0] ."-" . explode("$%", str_replace(" ", "", $p))[1];
            }
            $products = $n_products;
        }
        $count = 1;
        $prods = [];
        foreach($products as $prod) {
          $product = explode("-", $prod);
          $result = $conn->query("SELECT * FROM products WHERE nama = '$product[0]'");
          if ($result) {
            if ($result->num_rows > 0) {
                $produc = $result->fetch_assoc();
            } 
          }
          $prods[] = [$produc['nama'], $product[2], str_replace(",", ".", number_format(explode(',',$produc['harga'])[abs(intval(array_search($product[1], explode(",", $produc['size'])))-count(explode(',',$produc['harga']))+1)])), explode(",", $produc['size'])[abs(intval(array_search($product[1], explode(",", $produc['size'])))-count(explode(',',$produc['harga']))+1)]];
          echo
        '<div class="card productCard" style="margin-bottom: 0.5%;" id="' . $count .'NE" name="' . $produc['nama'] .'">
        <hr style="margin:0">
            <div class="inline product h-100" style="max-height: 150px;">
                <img src="/products/'. explode(",",$produc['image'])[0] .'.png" class="keranjangimage" width="25%" style="object-fit: contain">
                <div class="w-100 div-kiri">
                    <h6 class="rsd font prodName" style="margin-top: 3%" id="' . $count .'NX">'. $produc['nama'] .'</h6>
                    <div class="inline">
                    <h4 class="rsd">Rp </h4>
                    <h4 class="rsd  price" id="'. $count .'O">'. str_replace(",", ".", number_format(intval(explode(',',$produc['harga'])[abs(intval(array_search($product[1], explode(",", $produc['size'])))-count(explode(',',$produc['harga']))+1)]) * intval($product[2]))) .'</h4>
                    </div>';
                        echo '
                        <input type="hidden" value="' . abs(intval($product[1])) .'" id="' . $count .'M">
                        <input type="hidden" value="' . $produc['harga'] .'" id="' . $count .'H">
                        <input type="hidden" value="' . $produc['size'] .'" id="' . $count .'P">
                    </div>
                </div>
            </div>';
          
        unset($product);
        $count += 1;
        }
        echo '<br><hr style="margin:0"><br>';
        $price = 0;
        $count = 1;
        foreach($prods as $prod) {
            echo "<div class='w-100 inline'><div style='width: 4%;'></div> <h4 class='rsd' id='". $count ."TN'>$prod[1]</h4> <div style='width: 16%'></div><h4 class='rsd w-100'>";
            if($prod[3] != 'none'){
             echo "<span id='" . $count . "TM'>$prod[3]</span> - ";
            }
            echo "$prod[0]</h4><h4 class='rsd'>Rp</h4><h4 class='rsd'  id='" . $count ."B'>" .str_replace(",", ".", number_format(intval(str_replace(".", "",$prod[2])) * intval($prod[1])))."</h4></div>";
            $price += intval(str_replace(".", "", strval(intval(str_replace(".", "",$prod[2])) * intval($prod[1]))));
            $count += 1;
        }
        echo "<br><div class='w-100 inline'><h4 class='rsd'>Total</h4> <div style='width: 16%'></div><h4 class='rsd w-100'></h4><h4 class='rsd'>Rp</h4><h4 class='rsd' id='totalPrice'>" . str_replace(",", ".", number_format($price)) . "</h4></div>";
        $count += 1;
        ?>
        
  </button>
  <div id='PaymentForm'></div>
  <br><br><br><br><br><br><br><br>
</div>
        </div>
    </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>