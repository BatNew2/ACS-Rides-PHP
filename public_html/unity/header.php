
<nav class="navbar navbar-expand inline" aria-label="Offcanvas navbar large">
    <div class="container-fluid">
      <div class="input-group w-100">
          <span class="input-group-text" id="inputGroup-sizing-sm"><svg xmlns="http://www.w3.org/2000/svg" width=auto height=13 fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
      <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
      </svg></span>
        <input type="text" id='searchBar' class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm" placeholder="Cari Produk" style="height: 13;">
      </div>
      <div class="vl" style='margin-left: 4%;'></div>
      </div>
    
      <div class="offcanvas offcanvas-end text-bg-champ" tabindex="-1" id="offcanvasNavbar2" aria-labelledby="offcanvasNavbar2Label" style='width: 60px;'>
        <div class="offcanvas-header">
          <button type="button" class="btn-close btn-close-champ" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
            <li class="nav-item" style='margin-right: 2%;'>
              <a class="nav-link active" aria-current="page" href="/"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="currentColor" class="bi bi-house-door-fill" viewBox="0 0 16 16">
  <path d="M6.5 14.5v-3.505c0-.245.25-.495.5-.495h2c.25 0 .5.25.5.5v3.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5"/>
</svg></a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="/keranjang"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="currentColor" class="bi bi-cart-fill" viewBox="0 0 16 16">
  <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
</svg></a>
            </li>
            
            
            <?php
            if (!isset($_SESSION['username'])) {
            echo "<li class='nav-item' ><button type='button' class='btn btn-champ login' onclick='openform()'>Masuk</button></li>";
            } else {
                echo '<li class="nav-item">
              <a class="nav-link active" href="/logout"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
  <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
</svg></a>
            </li>';
            }
?>
          </ul>
        </div>
      </div>
    </div>
  </nav>
  <div class="form-signin m-auto signup-form card" style='padding: min(4%, 30px);' id="form-masuk">
    <div class="inline">
      <img src="/Unity.png" alt="" width="30%" style='max-width: 150px; object-fit: contain; '> 
      <div class='w-100'></div>
      <button type="button" class="close-button" onclick="closeform()" id='close-button'>
    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
      <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
    </svg>
      </button>
    </div>

    <br>
    <div class="inline">
        <button onclick="switchForm('masuk')" type='button' class='w-50 masuk rsd' id='selected' name='masuk'>Masuk</button>
    <button onclick="switchForm('daftar')" type='button' class='w-50 daftar rsd' id='not' name='daftar'>Daftar</button>
    </div>
    <div style='display: none' id='reset-pw'>
        <h3>Reset Password</h1>
        <h7>Masukkan email yang Anda gunakan untuk mendaftar di Unity Fashion</h4>
        <div class="form-floating">
      <input name='email' class="form-control" id="reset-pw-email" oninvalid="this.setCustomValidity('Isi nomor HP')">
      <label for="reset-pw-email">Email</label>
      <br>
    <span style='color:red;' id='reset-error'></span>
      <button class="btn w-100 py-2 btn-champ" type="button" onclick='reset_password()'>Reset</button>
      <br>
    </div>
    </div>
    <div style='display: none' id='success'>
        <h3>Cek Emailmu!</h1>
        <h7>Email berisi informasi untuk reset kata sandi sudah dikirim ke email kamu, bila tidak ditemukan bisa cek folder spam</h4>
        
    </div>
    <form id="mform" action='<?php echo $_SERVER["REQUEST_URI"]; ?>' method="POST">
    <input type="hidden" name="masuk" value="Log in">
    <div class="form-floating">
      <input name='phone' class="form-control" id="mnohp" placeholder="name@example.com" oninvalid="this.setCustomValidity('Isi nomor HP')">
      <label for="mnohp">No. HP</label>
    </div>
    <div class="form-floating">
      <input name='password' type="password" class="form-control" id="mpassword" placeholder="Kata Sandi">
      <label for="mpassword">Kata Sandi</label>
    </div>

    <div class="form-check text-start my-3">
      <input class="form-check-input" type="checkbox" id="" onclick="show_password()">
      <label class="form-check-label" for="flexCheckDefault">
        Tampilkan Kata Sandi
      </label>
    </div>
    
    <div style='margin-bottom: 2%;'><button type='button' class='not-button' style='color: black' onclick='lupa_password()'><u>Lupa Password?</u></button></div>
    <?php
          if (isset($masuk_error)){
            echo "<span style='color:red;' id='merror'>$masuk_error</span>";
          } else {
              echo "<span style='color:red;' id='merror'></span>";
          }
    ?>
    <button class="btn w-100 py-2 btn-champ" type="button" id='masuk_button' onclick="masuke()">Masuk</button>
  </form>
  <form style='display:none' id="dform" action='<?php echo $_SERVER["REQUEST_URI"]; ?>' method="POST">
      <input type="hidden" name="masuk" value="Sign up">
      <div class="form-floating">
      <input name='nama'class="form-control" id="dname" oninvalid="this.setCustomValidity('Isi nomor HP')" placeholder="name@example.com">
      <label for="dname">Nama</label>
    </div>
    <div class="form-floating">
      <input name='email'class="form-control" id="demail" placeholder="name@example.com" oninvalid="this.setCustomValidity('Isi nomor HP')">
      <label for="demail">Email</label>
    </div>
    <div class="form-floating">
      <input name='phone'class="form-control" id="dnohp" placeholder="name@example.com" oninvalid="this.setCustomValidity('Isi nomor HP')">
      <label for="dnohp">No. HP (08*********)</label>
    </div>
<!--            <select class="form-select" aria-label="Default select example" style="padding: 1rem .75rem" name='kelas'>-->
<!--  <option selected>Kelas</option>-->
<!--  <option value="7.1">7.1</option>-->
<!--  <option value="7.2">7.2</option>-->
<!--  <option value="7.3">7.3</option>-->
<!--  <option value="7.4">7.4</option>-->
<!--  <option value="7.5">7.5</option>-->
<!--  <option value="7.6">7.6</option>-->
<!--  <option value="8.1">8.1</option>-->
<!--  <option value="8.2">8.2</option>-->
<!--  <option value="8.3">8.3</option>-->
<!--  <option value="8.4">8.4</option>-->
<!--  <option value="8.5">8.5</option>-->
<!--  <option value="8.6">8.6</option>  -->
<!--  <option value="9.1">9.1</option>-->
<!--  <option value="9.2">9.2</option>-->
<!--  <option value="9.3">9.3</option>-->
<!--  <option value="9.4">9.4</option>-->
<!--  <option value="9.5">9.5</option>-->
<!--  <option value="9.6">9.6</option>-->
<!--</select>-->
    <div class="form-floating">
      <input name='password' type="password" class="form-control" id="dpassword" placeholder="Kata Sandi" oninvalid="this.setCustomValidity('Buatlah Kata Sandi min 8 karakter')">
      <label for="dpassword">Kata Sandi</label>
    </div>
    <div class="form-check text-start my-3">
      <input class="form-check-input" type="checkbox" id="flexCheckDefault" onclick="show_password1()">
      <label class="form-check-label" for="flexCheckDefault">
        Tampilkan Kata Sandi
      </label>
    </div>
    <?php
          if (isset($daftar_error)){
            echo "<span style='color:red;' id='derror'>$daftar_error</span>";
          } else {
              echo "<span style='color:red;' id='derror'></span>";
          }
    ?>
    <button class="btn w-100 py-2 btn-champ" type="button" id='daftar_button' onclick="daftar()">Daftar</button>
  </form>
  
</div>
<div style='background-color: #737272; z-index: 998; opacity: 0.8; width: 100%; height: 100%; position: fixed; left: 0; top: 0; display: none' id='formbackground'></div>
<script>
    var input = document.getElementById("searchBar");
    input.addEventListener("keypress", function(event) {
      if (event.key === "Enter") {
        event.preventDefault();
        window.location.href = "/search?q=" + input.value;
      }
    });
    function switchForm(type) {
        var mform = document.getElementById('mform');
        var dform = document.getElementById('dform');
        var selected = document.getElementById('selected');
        var not = document.getElementById('not');
        if (type === 'daftar' && selected.name === 'masuk') {
            selected.id = 'not';
            not.id = 'selected';
            mform.style.display = 'none';
            dform.style.display = 'block';
        }
        else if (type === 'masuk' && selected.name === 'daftar') {
            selected.id = 'not';
            not.id = 'selected';
            mform.style.display = 'block';
            dform.style.display = 'none';
        }
    }
    function show_password() {
  var field = document.getElementById("floatingPassword");
  if (field && field.type === "password") {
    field.type = "text";
  } else if (field) {
    field.type = "password";
  }
}
function show_password1() {
  var field = document.getElementById("floatingPassword1");
  if (field && field.type === "password") {
    field.type = "text";
  } else if (field) {
    field.type = "password";
  }
}
function openform() {
  var button = document.getElementById('form-masuk');
  var thing = document.getElementById('formbackground');
  document.getElementById('success').style.display = 'none'; 
  document.getElementById('reset-pw').style.display = 'none';
  document.getElementById('not').style.display = 'block';
     document.getElementById('selected').style.display = 'block';
     document.getElementById('mform').style.display = 'block';
  switchForm('masuk');
  button.style.display = 'block';
  thing.style.display = 'block';
}
function closeform() {
  var button = document.getElementById('form-masuk');
  var thing = document.getElementById('formbackground');
  button.style.display = 'none';
  thing.style.display = 'none';
}
function lupa_password(){
     document.getElementById('mform').style.display = 'none';
     document.getElementById('dform').style.display = 'none';
     document.getElementById('not').style.display = 'none';
     document.getElementById('selected').style.display = 'none';
     document.getElementById('reset-pw').style.display = 'block';
}
function success(){
   document.getElementById('reset-pw').style.display = 'none'; 
   document.getElementById('success').style.display = 'block'; 
}
function reset_password(){
    var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if (xhr.readyState === XMLHttpRequest.DONE) {
                if (xhr.status === 200) {
                    console.log(xhr.responseText); // Display the result of the PHP script
                    if (xhr.responseText == "ok") {
                        success();
                    } else if (xhr.responseText == "404") {
                        document.getElementById('reset-pw-email').innerHTML = 'Akun tidak terdaftar';
                    }
                } else {
                    console.log('Error: ' + xhr.status);
                }
            }
        };
        xhr.open('GET', '/reset-pw.php?email=' + encodeURIComponent(document.getElementById('reset-pw-email').value), true);
        xhr.send();
}
function daftar() {
    document.getElementById('derror').innerHTML = "";
    var name = document.getElementById('dname');
    var email = document.getElementById('demail');
    var phone = document.getElementById('dnohp');
    var password = document.getElementById('dpassword');
    if(document.getElementById('dname').value.trim() == ""){
        document.getElementById('derror').innerHTML = "Masukkan Nama";
        return 0;
    }
    if(document.getElementById('demail').value.trim() == ""){
        document.getElementById('derror').innerHTML = "Masukkan Email";
        return 0;
    }
    if(document.getElementById('dnohp').value.trim() == ""){
        document.getElementById('derror').innerHTML = "Masukkan Nomor HP anda";
        return 0;
    }
    if(document.getElementById('dpassword').value.trim().length > 33 || document.getElementById('dpassword').value.trim().length < 7){
        document.getElementById('derror').innerHTML = "Password harus mempunyai 8-32 karakter";
        return 0;
    }
    if(!(document.getElementById('demail').value.includes("@") && document.getElementById('demail').value.includes(".") )){
        document.getElementById('derror').innerHTML = "Masukan Email Valid";
        return 0;
    }
    if((document.getElementById('dnohp').value).trim().length < 10  && document.getElementById('dnohp').value.trim().length > 12){
        document.getElementById('derror').innerHTML = "Masukan Nomor Telepon Valid";
        return 0;
    }
    document.getElementById('dform').submit();
}
function masuke() {
    document.getElementById('merror').innerHTML = "";
    var name = document.getElementById('mname');
    var email = document.getElementById('memail');
    var phone = document.getElementById('mnohp');
    var password = document.getElementById('mpassword');
    if(document.getElementById('mnohp').value.trim() == ""){
        document.getElementById('merror').innerHTML = "Masukkan Nomor HP anda";
        return 0;
    }
    if(document.getElementById('mpassword').value.trim() == ""){
        document.getElementById('merror').innerHTML = "Masukkan kata sandi anda";
        return 0;
    }
    document.getElementById('mform').submit();
}
<?php
if(isset($error)) {
    if ($error != "") {
  echo "openform();";
  if ($error == 'daftar') {
    echo "switchForm('daftar');\n";
  }
    }
} else {
 echo "switchForm('masuk');\n";
}
if (isset($_GET['username'])) {
    echo 'closeform();';
}
?>
</script>