<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/ico" href="/unity-small.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>"<?php echo $_GET['q']; ?>" - Unity</title>
    <link href='/styles.css' rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@600&display=swap" rel="stylesheet">
  </head>
<body>
    <div class="m-auto card pembayaran" id='metodePembayaran' style='display: none;'>
  <button class="card w-100" style="padding: 0">
      <div class='inline h-100 w-100'>
    <img src="/payments/ovo.png" height="30px" style="border-right: var(--bs-card-border-width) solid var(--bs-card-border-color);">
    <p class='font w-100' style=' text-align: center; margin: auto; margin-right: auto; margin-left: auto;'>Nama Pembayaran</p>
      </div>
  </div>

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
    <?php 
        $search = $_GET['q'];
        $sql = "SELECT * FROM products ORDER BY id";
        $result = $conn->query($sql);
        $data = [];
        $results = [];

        while ($record = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            array_push($data, $record);
        }
        foreach($data as $d) {
            if (str_contains(strtolower($d['nama']), strtolower($search))) {
                $results[] = $d;
            }
        }
    ?>
    <br>
    <div class='div-kiri'>
        <h1 class=' font'>Hasil untuk "<?php echo $search ?>"</h1>
        <br>
        <div class='d-flex flex-wrap'>
        <?php
        foreach($results as $product) {
          echo '         
          <div style="margin-left: 3%; height: 100%; margin-bottom: 2%;" class="product">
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
        </div>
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