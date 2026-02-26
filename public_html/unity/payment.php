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
                <h1>Pembayaran</h1>
        <br>
<?php
        if(!isset($_SESSION['username'])) {
            header('Location: /');
            die();
        } else {
            $user = $_SESSION['username'];
            echo "<input type='hidden' id='logged' value='$user'>";
            $products = explode(",", $_SESSION['produk']);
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
          $prods[] = [$produc['nama'], $product[2], str_replace(",", ".", number_format(explode(',',$produc['harga'])[abs(intval($product[1])-count(explode(',',$produc['harga']))+1)])), explode(",", $produc['size'])[abs(intval($product[1])-count(explode(',',$produc['size']))+1)]];
          echo
        '<div class="card productCard" style="margin-bottom: 0.5%;" id="' . $count .'NE" name="' . $produc['nama'] .'">
        <hr style="margin:0">
            <div class="inline product h-100" style="max-height: 150px;">
                <img src="/products/'. explode(",",$produc['image'])[0] .'.png" class="keranjangimage" width="25%" style="object-fit: contain">
                <div class="w-100 div-kiri">
                    <h6 class="rsd font prodName" style="margin-top: 3%" id="' . $count .'NX">'. $produc['nama'] .'</h6>
                    <div class="inline">
                    <h4 class="rsd">Rp </h4>
                    <h4 class="rsd  price" id="'. $count .'O">'. str_replace(",", ".", number_format(intval(explode(',',$produc['harga'])[abs(intval($product[1])-count(explode(',',$produc['harga']))+1)]) * intval($product[2]))) .'</h4>
                    </div>
                    <div class="inline w-100h h-25" style="max-height: 50px">
                        <div class="btn-group" role="group" aria-label="Basic example" style="width: 40%;">
                            <button type="button" class="plus-button h-100" style="width: 32.5%; border: 1px solid #bdb2b2; border-radius: 20% 0px 0px 20%" onclick="negate(' . $count .')">-</button>
                            <input style="width: 32.5%; border: 1px solid #bdb2b2; text-align: center;" class="font" value="'.$product[2].'" id="'. $count .'" readonly>
                            <button type="button" class="plus-button h-100" style="width: 32.5%; border: 1px solid #bdb2b2; border-radius: 0px 20% 20% 0" onclick="add('. $count .')">+</button>
                        </div>';
                        if(count(explode(",",$produc['harga'])) != 1) {
                            echo '<div class="btn-group" role="group" aria-label="Basic example" style="width: 40%; margin-left: 17%;">
                            <button type="button" class="plus-button h-100" style="width: 32.5%; border: 1px solid #bdb2b2; border-radius: 20% 0px 0px 20%" onclick="negates('. $count  .')">-</button>
                            <input style="width: 32.5%; border: 1px solid #bdb2b2; text-align: center;" class="font h-100" value="'. explode(",", $produc['size'])[abs($product[1]-5)] . '" id="'. $count .'S" readonly>
                            <button type="button" class="plus-button h-100" style="width: 32.5%; border: 1px solid #bdb2b2; border-radius: 0px 20% 20% 0" onclick="adds('.$count.')">+</button>
                        </div>';
                        }
                        echo '
                        <input type="hidden" value="' . abs($product[1]) .'" id="' . $count .'M">
                        <input type="hidden" value="' . $produc['harga'] .'" id="' . $count .'H">
                        <input type="hidden" value="' . $produc['size'] .'" id="' . $count .'P">
                    </div>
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
    <div class='w-100 footer'>
    <button class="inline btn btn-champ" style="width: 90%; padding:1%; height: 6vh; margin-top: 2vh" type='button' onclick='bukaPembayaran()'>
            <p class='rsd font' style='margin:auto'>Pilih Metode Pembayaran <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-short" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8"/></p>
</svg></button></div>
        <script>
    if(document.getElementById('logged').value == "") {
        openform();
    }
        function add(type) {
            var input = document.getElementById(type);
            if (input.value < 10) {
            input.value  = parseInt(input.value) + 1;
            change(type);
            }
        }
        function negate(type) {
            var input = document.getElementById(type);
            if (input.value > 1) {
              input.value  = parseInt(input.value) - 1;
              
          change(type);
            }
        }
        function adds(type) {
          var input = document.getElementById(type + "S");
          var size = document.getElementById(type + "P").value.split(",").reverse();
          if (input.value != size[0]){
            for(var i=0; i < size.length; i++) {
              if (size[i] == input.value) {
                var current = i;
                break;
              }
            }
            document.getElementById(type + "M").value = i-1;
            document.getElementById(type + "TM").innerHTML = size[current-1];
            input.value = size[current-1];
            
          change(type);
          }
        }
        function negates(type) {
          var input = document.getElementById(type + "S");
          var size = document.getElementById(type + "P").value.split(",").reverse();
          if (input.value != size.slice(-1)){
            for(var i=0; i < size.length; i++) {
              if (size[i] == input.value) {
                var current = i;
                break;
              }
            }
            document.getElementById(type + "M").value = i+1;
            document.getElementById(type + "TM").innerHTML = size[current+1];
            input.value = size[current+1];
          change(type);
          }
        }
        function formatNumber(number, decimals = 0, decimalSeparator = ',', thousandSeparator = '.') {
          number = parseFloat(number);
    
          if (isNaN(number)) {
              return 'Invalid number';
          }
    
          let parts = number.toFixed(decimals).toString().split('.');
          parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousandSeparator);
    
          return parts.join(decimalSeparator);
        }
        function change(type) {
            var uang = document.getElementById(type + "O");
            var z = formatNumber(document.getElementById(type + "H").value.split(",").reverse()[parseInt(document.getElementById(type+"M").value)] * parseInt(document.getElementById(type).value));
            uang.innerHTML = z;
            document.getElementById(type + "B").innerHTML = z; 
            var total = 0;
            var prices = document.getElementsByClassName('price');
            for(var i=0; i < prices.length; i++) {
                total += parseInt(prices[i].innerHTML.replaceAll('.',''));
            }
            document.getElementById('totalPrice').innerHTML = formatNumber(total);
        }
        function bukaPembayaran(){
            var prices = document.getElementsByClassName('prodName');
         var x = "";
            for(var i=0; i < prices.length; i++) {
                    x = x + prices[i].innerHTML + "-" + document.getElementById(prices[i].id.replace('NX','M')).value + "-" + document.getElementById(prices[i].id.replace('NX','')).value + ",";
            }
        if(x != "") {
            var xhr = new XMLHttpRequest();
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                window.location.href = "/pilih-pembayaran";
                        } else {
                            console.log('Error: ' + xhr.status);
                        }
                    }
                };
                xhr.open('GET', '/add-session.php?produk=' + encodeURIComponent(x.slice(0, -1), true));
                xhr.send();
            
        }
        }
        
    </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>