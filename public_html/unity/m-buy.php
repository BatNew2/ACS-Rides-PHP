<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/ico" href="/unity-small.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['nama']; ?> - Unity</title>
    <link href='/styles.css' rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@600&display=swap" rel="stylesheet">
  </head>
<body>
    <?php 
    include 'header.php'
  ?>
<div class='body-div' 
  <?php
  if(!isMobile()) {
    echo "style='border-right: solid 1px #e2e3e5; border-left: solid 1px #e2e3e5;'";
  }
  ?>>
    <?php 
  $user = isset($_SESSION['username']) ? $_SESSION['username'] : '';
  echo "<input type='hidden' value='$user' name='user' id='userSession'>";
    ?>
    <div id='PaymentForm'></div>
<div id="carouselExampleAutoplaying" class="carousel slide productImage" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php
        $images = explode(",",$product['image']);
        echo '
      <div class="carousel-item active productImage">
        <img class="center" src="/products/' . $images[0] . '.png" height="300vw" style="object-fit:contain;">
      </div>';
        foreach(array_slice($images, 1) as $image){
        echo '
      <div class="carousel-item productImage">
        <img class="center" src="/products/' . $image . '.png" height="300vw" style="object-fit:contain; max-width: 100%">
      </div>';
        }
      ?>
    </div>
    <?php
    if(count($images) > 1) {
    echo '<button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>';
    }
    ?>
  </div>
  <hr style="margin: 0 !important;">
  <br>
  <input type='hidden' value="<?php echo $product['harga']; ?>" id='PriceList'>
  <input type='hidden' value="<?php echo $product['size']; ?>" id='SizeList'>
  <div style="margin-left: 6%; margin-top: 0.8%;">
  <h8 id='nama' style="font-size: 200%; font-family: Georgia, serif;" id='prodName'><?php echo $product['nama']; ?></h8>
  </div>
  <br>
  <h1 style="margin-left: 6%; margin-top: 0.8%; font-size: 220%; font-family: Georgia, serif;" id="price">Rp <?php echo str_replace(",", ".", number_format($prices[0])) ?></h1>
  <br>
    
   
       <form id='myform' method='get' action='/payment'>
           <?php
           $count = 0;
           if (count($sizes) != 1) {
           echo "<input type='hidden' id='size' value='5'>";
           echo '<h5 class="rsd" style="margin-left: 6%;">Size (Beda harga)</h5>';
           echo '<div class="btn-group" role="group" aria-label="Basic radio toggle button group" style="margin-left: 6%;">';
           echo "<form id='myform' method='get' action='/payment'>";
           foreach($sizes as $size) {
               if ($count == 0) {
               echo '<input type="radio" class="btn-check" name="size" id="' . $size . '" autocomplete="off" value="' . $size . '" onclick="switchPrice(' . abs($count-5) .')" checked>
    <label class="btn btn-outline-primary rsd" for="' . $size . '">'.$size.'</label>';
               } else {
                   echo '<input type="radio" class="btn-check" name="size" id="' . $size . '" autocomplete="off" value="' . $size . '" onclick="switchPrice(' . abs($count-5) .')">
    <label class="btn btn-outline-primary rsd" for="' . $size . '">'.$size.'</label>';
               }
            $count += 1;   
           }
           } else {
           echo "<input type='hidden' id='size' value='0'>";
           echo '<div class="btn-group" role="group" aria-label="Basic radio toggle button group" style="margin-left: 6%;">';
           echo "<form id='myform' method='get' action='/payment'>";
           }
           ?>
    
      </form>
  </div>
  <br>
  <br>
  <br>
  <br><br><br><br><br><br>
    </div>
  <div class="footer">
    <button type="button" class="btn btn-outline-secondary cart-icon" onclick="addCart()" style="padding: 0;">
      <img src="/cart-plus-fill.svg" width="80%" height="80%" style="float:right; margin-right: 10%;" id="svgpath">
                </button>
    <button class="btn btn-champ login buyFooter" type='button' onclick='buy()'>Beli Langsung</button>
  </div>
  <script>
    let size = 0;
    function addCart() {
     var user = document.getElementById('userSession').value;
     if(user === "") {
         openform();
         return 0;
     }
      var svgContainer = document.getElementById('svgpath');
      svgContainer.src = '/cart-check-fill.svg';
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
        xhr.open('GET', '/add-keranjang.php?size=' + encodeURIComponent(size) + "&product=" + encodeURIComponent(document.getElementById('nama').innerHTML), true); // Pass the parameter to PHP script
        xhr.send();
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
    function switchPrice(type) {
      var price = document.getElementById('PriceList').value.split(",").reverse()[type];
      document.getElementById('price').innerHTML = "Rp " + formatNumber(price);
      document.getElementById('size').value = type;
      size = type;
    }
      function buy() {
        if (document.getElementById('userSession').value != "") {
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
                xhr.open('GET', '/add_session.php?produk=' + encodeURIComponent(document.getElementById('nama').innerHTML + "-" + document.getElementById('size').value + "-1", true));
                xhr.send();
        }
        else {
            openform();
        }
     }
   </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>