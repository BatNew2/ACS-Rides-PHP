<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matching - Admin ACS Rides</title>
     <link rel="icon" type="image/ico" href="/static/ACS_Logo-nav.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="./static/css/styles.css" rel="stylesheet">
  </head>
<body>
  <?php 
    include ("header.php");
  ?>
  <br><br><br><br><br>
  <div class="container">
    <div class="row align-items-md-stretch">
      <div class="col-md-6">
        <div class="h-100 p-5 bg-body-tertiary border rounded-3">
          <div class="inline">
            <div class="small-profile" style="background-image: url(<?php echo $car_profile ?>)">
              <div class="transparent-no-opac"></div>
            </div>
            <h2 class="text-margin"><?php echo $car_user['fullname'] ?> (Rideshare)</h2>
          </div>

            <p>Name: <?php echo $car_user['fullname'] ?></p>
            <?php if ($car_user['nickname'] != "") {
              $nick = $car_user['nickname'];
              echo "<p>Nickname: $nick</p>";
}?>
            <p>Class: <?php echo $car_user['grade'] ?> <?php echo $car_user['grade_class'] ?></p>
            <p>Phone: <?php echo $car_user['phone'] ?></p>
            <p>Email: <?php echo $car_user['email'] ?></p>
            <p></p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="h-100 p-5 bg-body-tertiary border rounded-3">
                    <div class="inline">
            <div class="small-profile" style="background-image: url(<?php echo $request_profile ?>)">
              <div class="transparent-no-opac"></div>
            </div>
            <h2 class="text-margin"><?php echo $request_user['fullname'] ?> (Request)</h2>
          </div>
            <p>Name: <?php echo $request_user['fullname'] ?></p>
            <?php if ($request_user['nickname'] != "") {
              $nick = $request_user['nickname'];
            echo "<p>Nickname: $nick</p>";
            } ?>
            <p>Class: <?php echo $request_user['grade'] ?> <?php echo $request_user['grade_class'] ?></p>
            <p>Phone: <?php echo $request_user['phone'] ?></p>
            <p>Email: <?php echo $request_user['email'] ?></p>
            <p></p>
        </div>
      </div>
    </div>
  </div>
  <br>
  <br>
      <div class="container">
    <div class="row align-items-md-stretch">
      <div class="col-md-6">
        <div class="h-100 p-5 bg-body-tertiary border rounded-3">
            <h2>Rideshare</h2>
            <p>Code: <?php echo $this_car['code'] ?></p></p>
            <p>Days: <?php echo $this_car['days'] ?></p>
            <p>Address: <?php echo $this_car['address'] ?></p>
            <p>Registered: <?php echo $this_car['registered'] ?></p>
            <p>Note: <?php echo $this_car['note'] ?></p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="h-100 p-5 bg-body-tertiary border rounded-3">
            <h2>Request</h2>
            <p>Code: <?php echo $this_request['code'] ?></p>
            <p>Days: <?php echo $this_request['days'] ?></p>
            <p>Address: <?php echo $this_request['address'] ?></p>
            <p>Registered: <?php echo $this_request['registered'] ?></p>
            <p>Note: <?php echo $this_request['note'] ?></p>
        </div>
      </div>
    </div>
    <?php
        $url = 'https://maps.googleapis.com/maps/api/distancematrix/json';
        $params = array(
            'origins' => json_encode($this_car['address']),
            'destinations' => json_encode($this_request['address']),
            'travelMode' => 'DRIVING',
            'unitSystem' => 0,
            'key' => "AIzaSyAy2rO5YJqd2aZCHdytrYqLe-ucygfKpqI",
        );
        $url .= '?' . http_build_query($params);
        // Initialize cURL session
        $ch = curl_init($url);
        
        // Set cURL options
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // Execute cURL session and get the response
        $response = curl_exec($ch);
        
        // Check for cURL errors
        if (curl_errno($ch)) {
            echo 'Curl error: ' . curl_error($ch);
        }
        
        // Close cURL session
        curl_close($ch);
        
        // Decode the JSON response
        $data = json_decode($response, true);
        
        // Check if the request was successful
        if ($data['status'] == 'OK') {
            // Process the distance matrix data
            $distance = $data['rows'][0]['elements'][0]['distance']['text'];
        } else {
            // Handle the error
            echo '<h1 class="cream-c">Error: ' . $data['error_message'] . "</h1>";
        }
    ?>
          <div class="inline w-100">
               <form class="w-50" method="get" action="/matching/match">
                   <h3 class='cream-c'>Note to users:</h3>
                   <textarea class="form-control" id="note" name="note" rows="4" cols="50" style="width: 200%;">Accurate distance: <?php echo $distance ?></textarea>
              <br>
                   <input type="hidden" name="old" value="<?php echo $_GET['old'] ?>">
              <input type="hidden" name="code" value="<?php echo $_GET['code'] ?>">
              <input type="hidden" name="distance" value="<?php echo $distance ?>">
              <input type="hidden" name="type" value="<?php echo $_GET['type'] ?>">
              <input type="hidden" name="match" value="yes">
                   <button class="btn btn-success py-2 w-100" type="submit">Match</button>
               </form>
                  <form class="w-50" method="get" action="/admin/rideshares">
                      <br><br><br><br><br><br><br>
                      <input type="hidden" name="code" value="<?php echo $_GET['old'] ?>">
                      <?php if ($_GET['type'] == 'cars'): ?>
                        <input type="hidden" name="request_type" value="cars">
                      <?php else: ?>
                        <input type="hidden" name="request_type" value="requests">
                      <?php endif ?>
                      <input type="hidden" name="type" value="<?php echo $_GET['type'] ?>">
                      <button class="btn btn-danger py-2 w-100 back-btn">Back</button>
                  </form>
          </div>
          <br>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>