<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Match - Admin ACS Rides</title>
     <link rel="icon" type="image/ico" href="/static/ACS_Logo-nav.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="/static/css/styles.css" rel="stylesheet">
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
    <br>
    <div class="w-100">
        <div class="h-100 p-5 bg-body-tertiary border rounded-3 wrap-div">
          <h2><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-calendar2-check-fill users-custom" viewBox="0 0 16 16">
  <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5m9.954 3H2.545c-.3 0-.545.224-.545.5v1c0 .276.244.5.545.5h10.91c.3 0 .545-.224.545-.5v-1c0-.276-.244-.5-.546-.5m-2.6 5.854a.5.5 0 0 0-.708-.708L7.5 10.793 6.354 9.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0z"/>
</svg>Match Information</h2>
      <p>Note: <?php echo $note ?></p>
      <br>
        </div>
      </div>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>