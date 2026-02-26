<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/ico" href="/unity-small.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Unity</title>
    <link href='./styles.css' rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@600&display=swap" rel="stylesheet">
  </head>
<body>
  <?php include 'header.php'; ?>
  <div class='body-div'<?php
  if(!isMobile()) {
    echo "style='border-right: solid 1px #e2e3e5; border-left: solid 1px #e2e3e5;'";
  }
  ?>>
    <br>
    <div class="div-kiri">
        <h1>Keranjangmu</h1>
        <br>
        <?php
        if(!isset($_SESSION['username'])) {
            echo '<input type="hidden" id="logged" value="">';
            $barang = [];
        } else {
            $user = $_SESSION['username'];
            echo "<input type='hidden' id='logged' value='$user'>";
            $sql = "SELECT * FROM keranjang WHERE user = '$user'";
            $result = $conn->query($sql);
            if ($result) {
                if ($result->num_rows > 0) {
                    $data = $result->fetch_assoc();
                    $barang = explode(",",$data['barang']);
                    $barang = array_slice($barang, 0, -1);
                } else {
                    $barang = [];
                }
            }
        }
        $count = 1;
        foreach($barang as $prod) {
          $product = explode("-", $prod);
          $result = $conn->query("SELECT * FROM products WHERE nama = '$product[0]'");
          if ($result) {
            if ($result->num_rows > 0) {
                $produc = $result->fetch_assoc();
            } 
          }

          echo
        '<div class="card productCard" style="margin-bottom: 2.5%;" id="' . $count .'NE" name="' . $produc['nama'] .'">
        <div class="w-100 h-100 inline">
        <input type="checkbox" id="'. $count .'Q" value="'.$prod.'" style="margin:5px; height: 20px; width: 20px;" onclick="change('.$count.')">
        <div class="w-100"></div>
        <button type="button" class="close-button" style="height:23px;width:23px; margin-top: 0.4%; margin-right: 4%;" onclick="remove(' . $count .')"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
  <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
</svg></button>
        </div>
        <hr style="margin:0">
            <div class="inline product h-100" style="max-height: 150px;">
                <img src="/products/'. explode(",",$produc['image'])[0] .'.png" class="keranjangimage" width="25%" style="object-fit: contain">
                <div class="w-100 div-kiri">
                    <h6 class="rsd font prodName" style="margin-top: 3%" id="' . $count .'NX">'. $produc['nama'] .'</h6>
                    <div class="inline">
                    <h4 class="rsd">Rp </h4>
                    <h4 class="rsd  price" id="'. $count .'O">'. str_replace(",", ".", number_format(explode(',',$produc['harga'])[abs(intval($product[1])-count(explode(',',$produc['harga']))+1)])) .'</h4>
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

        ?>
    </div>
                <br><br><br><br><br><br>
  </div>
  <div class='footer' style="height: 11%;">
        <div class='inline w-100' style='margin-left: 4%; margin-top: 0.5%;'>
            <h2 class='rsd'>Total: Rp </h2><h2 class='rsd' id='totalPrice'> 0</h2>
        </div>
        
            <button class="btn btn-champ login rsd" style='width: 95%; ' type="button" onclick="beli()">Beli(<label id='prodCount'>0</label>)</button>
            </div>
            
  </div>
    </div>
    <script>
    if(document.getElementById('logged').value == "") {
        openform();
        document.getElementById('close-button').style.display = 'none';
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
            input.value = size[i-1];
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
            input.value = size[i+1];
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
            uang.innerHTML = formatNumber(document.getElementById(type + "H").value.split(",").reverse()[parseInt(document.getElementById(type+"M").value)] * parseInt(document.getElementById(type).value));
            var total = 0;
            var x = 0;
            var prices = document.getElementsByClassName('price');
            for(var i=0; i < prices.length; i++) {
                if(document.getElementById((prices[i].id.replace('O', 'Q'))).checked){
                total += parseInt(prices[i].innerHTML.replaceAll('.',''));
                x += 1;
                }
            }
            document.getElementById('totalPrice').innerHTML = formatNumber(total);
            document.getElementById('prodCount').innerHTML = x;
        }
        function remove(type) {
             var user = document.getElementById('logged').value;
             document.getElementById(type +"NE").style.display = 'none';
              var xhr = new XMLHttpRequest();
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                            console.log(xhr.responseText); // Display the result of the PHP script
                        } else {
                            console.log('Error: ' + xhr.status);
                        }
                    }
                };
                xhr.open('GET', '/remove-product.php?name=' + encodeURIComponent(document.getElementById(type +"NE").getAttribute('name')), true); // Pass the parameter to PHP script
                xhr.send();
    }
    function beli() {
         var prices = document.getElementsByClassName('prodName');
         var x = "";
            for(var i=0; i < prices.length; i++) {
                if(document.getElementById((prices[i].id.replace('NX', 'Q'))).checked){
                    x = x + prices[i].innerHTML + "-" + document.getElementById(prices[i].id.replace('NX','M')).value + "-" + document.getElementById(prices[i].id.replace('NX','')).value + ",";
                }
            }
        if(x != "") {
            var xhr = new XMLHttpRequest();
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                window.location.href = "/payment";
                        } else {
                            console.log('Error: ' + xhr.status);
                        }
                    }
                };
                xhr.open('GET', '/add_session.php?produk=' + encodeURIComponent(x.slice(0, -1), true));
                xhr.send();
        form.submit();
        } else {
            alert('Pilih Produk')
        }
    }
    </script>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</html>
