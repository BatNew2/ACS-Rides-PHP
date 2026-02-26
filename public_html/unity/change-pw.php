<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/ico" href="/unity-small.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Kata Sandi - Unity</title>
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
    <div style='position: fixed; bottom: 50%; left: 50%; transform: translate(-50%, 0); width: 75%;'>
        
    <h1 class='font'>Reset Kata Sandi</h1>
    <br>
    <input type='hidden' value='<?php echo $user['email'] ?>' id='email'>
    <input type='hidden' value='<?php echo $user['phone'] ?>' id='phone'>
        <div class="form-floating" style='width: 100%;'>
      <input name="password" class="form-control" id="reset-pws-email">
      <label for="reset-pw-email">Kata Sandi Baru</label>
    </div>
    <div class="form-floating" style='width: 100%;'>
      <input name="password" class="form-control" id="reset-pw-emaisl">
      <label for="reset-pw-emaisl">Tulis Kata Sandi Baru Lagi</label>
    </div>
      <br>
    <span style="color:red;" id="reset-e"></span>
      <button class="btn w-100 py-2 btn-champ" type="button" onclick="change_password()" style='width: 100%;'>Reset</button>
      <br>
    </div>
  </div>
        <br><br><br><br>
    </div>
    <script>
        function change_password() {
            document.getElementById('reset-e').innerHTML = '';
            if (document.getElementById('reset-pws-email').value === document.getElementById('reset-pw-emaisl').value) {
                if (document.getElementById('reset-pws-email').value == "" || document.getElementById('reset-pw-emaisl').value == ""){
                    document.getElementById('reset-e').innerHTML = 'Buat kata sandi baru dan tulis ulang';
                } else {
                    var xhr = new XMLHttpRequest();
                    xhr.onreadystatechange = function() {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                            console.log(xhr.responseText); // Display the result of the PHP script
                            if (xhr.responseText == 'ok') {
                                window.location.href = "/";
                            }
                        } else {
                        }
                    }
                    };
                    xhr.open('GET', '/change-pass.php?email=' + encodeURIComponent(document.getElementById('phone').value, true) + "&password=" + encodeURIComponent(document.getElementById('reset-pws-email').value), true);
                    xhr.send();
                }
            } else {
                document.getElementById('reset-e').innerHTML =  'Kata Sandi Baru tidak cocok dengan Kata Sandi Baru yang ditulis ulang';
            }
        }
    </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>