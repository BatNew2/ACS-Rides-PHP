<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Info - ACS Rides</title>
    <link rel="icon" type="image/ico" href="/static/ACS_Logo-nav.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="./static/css/styles.css" rel="stylesheet">
  </head>
<body>
  <?php
  include ("header.php"); 
  ?>
  <br><br>
  <div class='vert-div'>
  <div class="container">
          <div class="h-100 p-5 bg-body-tertiary border rounded-3">
              <h2><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-person-lines-fill custom-bi" viewBox="0 0 16 16">
  <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm-5 6s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zM11 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5zm.5 2.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1h-4zm2 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1h-2zm0 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1h-2z"/>
</svg><?php echo $owner['fullname'];?>'s Request</h2>
              <br>
          <div class="row align-items-md-stretch">
              <div class="col-md-6">
                  <h3>Owner:</h3>
                  <ul>
                      <li><h5>Full name: <?php echo $owner['fullname'];?></h5></li>
                      <?php
                      $nickname = $owner['nickname'];
                      if ($nickname != "") {
                        echo "<li><h5>Nickname: $nickname</h5></li>";
                      }
                      ?>
                      <li><h5>Class: <?php echo $owner['grade'] . " " . $owner['grade_class']; ?></h5></li>
                      <li><h5>Contact Information:</h5>
                          <ul>
                              <li><h5>Phone: <?php echo $owner['phone'];?></h5></li>
                              <li><h5>Email: <?php echo $owner['email'];?></h5></li>
                          </ul>
                      </li>
                  </ul>
                            <div class="col-md-6">
                  <h3>RideShare information:</h3>
                  <ul>
                      <li><h5>Address: <?php echo $request['address'];?></h5></li>
                      <li><h5>Days: <?php echo $request['days'];?> </h5></li>
                      <li><h5>Notes: <?php echo $request['note'];?> </h5></li>
                          </ul>
                      </li>
                  </ul>
              </div>
          </div>
      </div>
  </div>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>