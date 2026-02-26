<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/ico" href="/unity-small.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay - Unity</title>
    <link href='/styles.css' rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@600&display=swap" rel="stylesheet">
  </head>
<body style='height: 100vh'>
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
<div class='h-100 w-100'>
    <iframe src="https://tripay.co.id/checkout/<?php echo $data['tripay_reference'] ?>" class='h-100 w-100' id='iframe'></iframe>
        </div>
    </div>
    <script>
        const iframe = document.getElementById('iframe');
        iframe.onload = function() {
            var y = iframe.contentWindow || iframe.contentDocument;
            if (y.document)y = y.document;
            y.open();
            console.log(tString(y));
            y.close();
        }
    </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>