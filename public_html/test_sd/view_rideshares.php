<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Rideshares - Admin ACS Rides</title>
    <link rel="icon" type="image/ico" href="../static/ACS_Logo-nav.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="./static/css/styles.css" rel="stylesheet">
</head>
    <body>
    <?php include "header.php"; ?>
      <br><br><br><br><br>
                <div class="users-div">
           <h3><?php echo ucfirst($type) . "($num"; ?> users)</h3>
       </div>
         <br>
         <div class="w-75 users-div">
         <form class="inline" method="get" action="/admin/rideshares">
             <input name="request_type" type="hidden" value="<?php echo $type; ?>">
             <input name='filter' class='form-control' id='floatingPassword' placeholder='Search'>
             <input name='type' type='hidden' value="<?php echo $type; ?>">
             <select name='search_type' class='form-control' id='floatingPassword' placeholder='type'>
                <option value='email'>Email</option>
                <option value='days'>Days</option>
                <option value='code'>Code</option>
            </select>
         <button class="btn btn-secondary w-100 py-2" type="submit">Search</button>
         </form>
         </div>
         <br>
     <?php foreach ($cars as $car): ?>
<div class="w-75 p-5 bg-body-tertiary border rounded-3 wrap-div users-div">
    <?php if ($type == "requests"): ?>
          <a href="/request/<?php echo $car[1]["code"]; ?>"><h4>
              <?php echo $car[1]["email"]; ?>'s request
          </h4></a>
    <?php else: ?>
        <a href="/car/<?php echo $car[1]["code"]; ?>"><h4>
              <?php echo $car[1]["owner"]; ?>'s car
          </h4></a>
    <?php endif; ?>
          <p>Code: <?php echo $car[1]["code"]; ?></p>
          <p>Days: <?php echo $car[1]["days"]; ?></p>
          <p>Address: <?php echo $car[1]["address"]; ?></p>
          <p>Registered: <?php echo $car[1]["registered"]; ?></p>
    <?php if ($car[1]["note"] != "") {
        echo "<p>Note: " . $car[1]["note"] . "</p>";
    } ?>
    <?php if (!isset($code)): ?>
    <form method="get" action="/admin/rideshares">
        <?php if ($type == "requests") {
            echo "<input name='request_type' type='hidden' value='cars'>";
        } else {
            echo '<input name="request_type" type="hidden" value="requests">';
        } ?>
            <input name="type" type="hidden" value="<?php echo $type; ?>">
        <input name="code" type="hidden" value="<?php echo $car[1]["code"]; ?>">
        <button class="btn btn-primary w-100 py-2" type="submit">Match</button>
    </form>
    <?php else: ?>
    <p>Distance: <?php echo $car[0]; ?> degrees (<?php echo floatval($car[0]) * 111; ?> km)</p>
    <form method="get" action="/admin/rideshares">
        <input name="old" type="hidden" value="<?php echo $code; ?>">
        <input name="distance" type="hidden" value="<?php echo $car[0]; ?>">
        <?php if ($type == "requests") {
            echo '<input name="type" type="hidden" value="cars">';
        } else {
            echo '<input name="type" type="hidden" value="requests">';
        } ?>
        <input name="code" type="hidden" value="<?php echo $car[1]["code"]; ?>">
        <button class="btn btn-primary w-100 py-2" type="submit">Match</button>
    </form>
    <?php endif; ?>
</div>
       <br>
       <?php endforeach; ?>
        <script src="/static/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>