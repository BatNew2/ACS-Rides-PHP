<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/ico" href="/unity-small.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Payment - Unity</title>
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
    if(isset($_SESSION['username'])) {
            $user = $_SESSION['username'];
            echo "<input type='hidden' id='logged' value='$user'>";
        }
    ?><br>
    <div class='ldiv-kiri'>
            <h1 class='lrsd font'>Pilih Metode Pembayaran</h1><br>
            </div>
    <div class="form-floating">
      <input name='nama'class="form-control" id="e" oninvalid="this.setCustomValidity('Isi nomor HP')" placeholder="name@example.com">
      <label for="dname">Nama/Kelas</label>
    </div>
    <div class="form-floating">
      <input name='nama'class="form-control" id="nohp" oninvalid="this.setCustomValidity('Isi nomor HP')" placeholder="name@example.com">
      <label for="nohp">No.Hp</label>
    </div>
    <div class="form-floating">
      <input name='nama'class="form-control" id="harga" oninvalid="this.setCustomValidity('Isi nomor HP')" placeholder="name@example.com">
      <label for="harga">Harga</label>
    </div>
    <div class="form-floating">
      <input name='nama'class="form-control" id="produk" oninvalid="this.setCustomValidity('Isi nomor HP')" placeholder="name@example.com">
      <label for="produk">Nama Produk/Size/Quantity (produk berbeda dipisah dgn ,)</label>
    </div> 
    <br>
        <div class="m-auto card pembayaran" id='metodePembayaran'>
  <div class=" w-100" style="padding: 0">
      <?php
      if(isset($_GET['tripay_reference'])) {
          $ref = $_GET['tripay_reference'];
          $sql = "SELECT * FROM tbl_invoices WHERE tripay_reference = '$ref'";
        $result = $conn->query($sql);
        if ($result) {
            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
                if($product['status'] == "PAID") {
                    $_SESSION['trans_prod'] = $_GET['tripay_reference'];
                    $tripay_reference = $_GET['tripay_reference'];
                    echo "<script>window.location.href = '/transaksi/'+ '$tripay_reference';</script>";
                }
            } 
        }
      }
      $res = array_reverse($response['data']);
      $yes = false;
      foreach($res as $p) {
          if ($prods <= $max[$p['code']]) {
              $yes = true;
              echo "
              <button class='inline h-100 w-100' style='border: var(--bs-card-border-width) solid var(--bs-card-border-color); background: none;' onclick='choose(" . '"' . $p['code'] . '"' .")'>
              <div style='padding-left: 2%;padding-top: 2%; padding-bottom: 2%; padding-right: 0; border-right: var(--bs-card-border-width) solid var(--bs-card-border-color); width: 45%;' class=' h-100'>
    <img src='/payments/" . $p['code'] .".png' width='100vw'>
                  </div>
    <p class='rsd font w-100' style=' text-align: center; margin: auto; margin-right: auto; margin-left: auto;'>". $p['name'] ."</p>
      </button>
              ";
          }
      }
      if ($yes == false) {
          echo "<h1 class='rsd font'>Total transaksi anda melebihi total maksimal kami. Anda dapat membagi transaksi anda menjadi beberapa transaksi lebih kecil</h1>";
      }
      ?>
  </div>
        </div>
        <br><br><br><br>
    </div>
    <script>
        function choose(method) {
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        console.log(xhr.responseText);
                        var response = JSON.parse(xhr.responseText);
                        if (response['success'] == 'true') {
                          window.location.href = "/pay/" + response['code'];
                        } else {
                          document.getElementById('metodePembayaran').innerHTML = response['message'];
                        }
                    } else {
                        console.log('Error: ' + xhr.status);
                    }
                }
            };
            console.log('/buat_pay.php?method=' + method + "&name=" + encodeURI(document.getElementById("e").value) + "&nohp=" + encodeURI(document.getElementById("nohp").value) + "&harga=" + encodeURI(document.getElementById("harga").value) + "&produk=" + encodeURI(document.getElementById("produk").value));
            xhr.open('GET', '/buat_pay.php?method=' + method + "&name=" + encodeURI(document.getElementById("e").value) + "&nohp=" + encodeURI(document.getElementById("nohp").value) + "&harga=" + encodeURI(document.getElementById("harga").value) + "&produk=" + encodeURI(document.getElementById("produk").value), true);
            xhr.send();
            console.log('starting');
        }
    </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>