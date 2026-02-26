<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/ico" href="/unity-small.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unity Fashion</title>
    <link href='./styles.css' rel="stylesheet">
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
  <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner"  style="height: min(35vw, 280px); width: 100%; margin-left: auto; margin-left: auto;">
    <div class="carousel-item active" style='height: 100%;'>
              <img src="banners/1.png" class="d-block w-100" alt="..." style="object-fit: contain;height: 100%;" loading="lazy">
            </div>
    <?php
     $imgs = array_slice(scandir("/home/u654450900/public_html/unity/banners"), 3);
     foreach($imgs as $img){
      echo '<div class="carousel-item" style="height: 100%;">
              <img src="banners/'. $img .'" class="d-block w-100" alt="..." style="object-fit: contain;height: 100%;" loading="lazy">
            </div>
      ';
     }
      ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true" style='color:black'></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <hr style="margin: 0 !important;">
  <br>
  <h1 style="margin-left: 3%;" class='font ul'>Tees</h1>
  <div class="scrollmenu">
    <?php
    $tees = [];
    $hats = [];
        foreach($data as $product) {
            if ($product['type'] == "Tee") {
              $tees[] = $product; 
            } elseif ($product['type'] == "Hat") {
                $hats[] = $product;
            }
        }
        foreach($tees as $product) {
           echo '         
          <div style="margin-left: 3%; height: 100%;" class="product">
           <button class="not-button" style="height: 100%" onclick="redirect(' . "'/buy/" . str_replace(" ", "-", $product['nama']) . "'" . ')">
          <div class="card" style="width: 16vh; height: 100%">
          <div class="h-100">
            <img class="card-img-top" src="products/' . explode(",", $product['image'])[0] . '.png" alt="Card image cap" style="margin-top: auto; margin-bottom: auto;">
            <div class="h-100"></div>
            </div>
            <div class="card-body" style="height: 100%; padding-bottom: 5%;">
              <p class="card-text" style="height: 48px; margin: 0">' . $product['nama'] .  '</p>
              <h5 class="card-title">Rp ' . str_replace(",", ".", number_format(explode(",", $product['harga'])[0])) . '</h5>
              <a href="/buy/' . str_replace(" ", "-", $product['nama']) . '" class="btn btn-primary" style="width: 100%; margin-bottom: 0">Beli</a>

              </div>
            </div>
          </button>
          </div>';
        } 
         
              ?>
              
  </div>
              <br>
  <h1 style="margin-left: 3%;" class='font ul'>Hats</h1>
  <div class="scrollmenu">
      <?php 
        foreach($hats as $product) {
            echo '         
          <div style="margin-left: 3%; height: 100%;" class="product">
           <button class="not-button" style="height: 100%" onclick="redirect(' . "'/buy/" . str_replace(" ", "-", $product['nama']) . "'" . ')">
          <div class="card" style="width: 16vh; height: 100%">
          <div class="h-100">
            <img class="card-img-top" src="products/' . explode(",", $product['image'])[0] . '.png" alt="Card image cap" style="margin-top: auto; margin-bottom: auto;">
            </div>
            <div class="card-body" style="height: 180px;">
              <p class="card-text" style="height: 48px">' . $product['nama'] .  '</p>
              <h5 class="card-title">Rp ' . str_replace(",", ".", number_format(explode(",", $product['harga'])[0])) . '</h5>
              <a href="/buy/' . str_replace(" ", "-", $product['nama']) . '" class="btn btn-primary" style="width: 100%;">Beli</a>

              </div>
            </div>
          </button>
          </div>';
        }
      ?>
</div>
<br><br><br><br><br>
</div>
<script>
    function redirect(url) {
        console.log(url);
        window.location.href = url;
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>