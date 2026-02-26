<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Car - ACS Rides</title>
       <link rel="icon" type="image/ico" href="/static/ACS_Logo-nav.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="/static/css/styles.css" rel="stylesheet">
</head>
    <body>
      <?php 
        include("header.php");
      ?>      <br>
      <br>
      <br>
    <div class='vert-div'>
    <extra class="container d-flex align-items py-4 bg-body-tertiary">
        <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
          <symbol id="check2" viewBox="0 0 16 16">
            <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"></path>
          </symbol>
          <symbol id="circle-half" viewBox="0 0 16 16">
            <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"></path>
          </symbol>
          <symbol id="moon-stars-fill" viewBox="0 0 16 16">
            <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"></path>
            <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"></path>
          </symbol>
          <symbol id="sun-fill" viewBox="0 0 16 16">
            <path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"></path>
          </symbol>
        </svg>


    <main class="form-signin w-100 m-auto row align-items-center">
      <div class="col-md-1 col-lg-2 col-xl-2 col-xxl-2"></div>
      <?php if ($done != true): ?>
      <form class="col-sm-12 col-md-10 col-lg-8 col-xl-8 col-xxl-8" method="post" action="/rideshare/add-request">
        <h1 class="h3 mb-3 fw-normal">Find Rideshare</h1>
        <h6 class="h6 mb-3 fw-normal">If you have created a request before, this request will replace that one.</h6>

        <div class="form-floating has-validation">
          <input class="form-control" id="floatingInput" value="" name="address">
        <?php
          echo "<span style='color:red;'>$addresse</span>"
          ?>
          <label class="floatingInput">Street Name</label>
        </div>
          <br>
                        <label>Days to RideShare</label>
           <div class="form-floating has-validation">
              <input class='radio day' value='Monday' name='monday' type='radio'> Monday<br>
              <input class='radio day' value='Tuesday' name='tuesday' type='radio'> Tuesday<br>
              <input class='radio day' value='Wednesday' name='wednesday' type='radio'> Wednesday<br>
              <input class='radio day' value='Thursday' name='thursday' type='radio'> Thursday<br>
              <input class='radio day' value='Friday' name='friday' type='radio'> Friday<br>
          </div>
          <button type="button" id="clearOptions" class='clearOptions'>Clear Options</button>
          <br>
          <?php
            echo "<span style='color:red'>$daye</span>"
          ?>
          <br>
          <div class="form-floating has-validation">
          <input name="note" class="form-control" id="floatingInput">
          <label class="floatingInput">Note (time/other specific requests)</label>
          </div>
          <br>
        <div class="form-floating">
          <?php
          echo "<input type='password' class='form-control' id='passwordField' value='' name='password'>";
          echo "<span style='color:red'>$passworde</span>";
          ?>
          <label for="floatingPassword">ACS Rides Password</label>
        </div>
          <?php
            echo "<span style='color:red'>$error</span>"
          ?>
        <div class="inline">
            <input type="checkbox" onclick="show_password()"> <p class="readjust">Show Password</p>
        </div>
        <button class="btn btn-primary w-100 py-2" type="submit">Add car</button>
        <br><br>
      </form>
      
            <script>
      document.getElementById("clearOptions").addEventListener("click", function(event) {
        clear(event);
      });
    </script>
        <?php else: ?>
                <h1 class="h2 mb-3 fw-normal">Request added</h1>
        <h3 class="h5 mb-3 fw-normal">Please wait for emails when we find a RideShare partner with you</h3>
        <h3 class="h5 mb-3 fw-normal">Your address: (If wrong please retry and enter a street or building name near you)</h3>
        <h5 class="h5 mb-3 fw-normal"><?php echo $location["results"][0]["formatted_address"] ?></h3>
        <div id="googleMap" style="width:100%;height:400px;"></div>
        <script>
            function myMap() {
                var mapProp= {
                  center:new google.maps.LatLng(<?php echo strval($location['results'][0]['geometry']['location']['lat']) ?>, <?php echo strval($location['results'][0]['geometry']['location']['lng'])?>),
                  zoom:20,
                  mapTypeId: google.maps.MapTypeId.ROADMAP
                };
                var map = new google.maps.Map(document.getElementById("googleMap"),mapProp);
                }
            </script>
            
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAy2rO5YJqd2aZCHdytrYqLe-ucygfKpqI&callback=myMap"></script>
                    <?php endif; ?>
        

    </main></extra>
    </div>
    <script src="/static/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

</body>

</html>