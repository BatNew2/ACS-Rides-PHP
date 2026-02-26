<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matches - Admin ACS Rides</title>
    <link rel="icon" type="image/ico" href="/static/ACS_Logo-nav.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="./static/css/styles.css" rel="stylesheet">
</head>
    <body>
         <?php
         include ('header.php');
        ?>
      <br><br><br><br>
                <div class="users-div">
           <h3 class='cream-c'>Matches(<?php echo $num; ?> matches)</h3>
       </div>
         <br>
         <div class="w-75 users-div">
         <form class="inline" method="get" action="/admin/matches">
          <input class="form-control" id="floatingPassword"placeholder="Search" name='filter'>
          <select name='type' class='form-control' id='floatingPassword' placeholder='type'>
            <option value='car_user'>Car Owner</option>
            <option value='car'>Car Code</option>
            <option value='admin'>Admin</option>
            <option value='request_user'>Request User</option>
            <option value='request'>Request Code</option>
          </select>
         <button class="btn btn-secondary w-100 py-2" type="submit">Search</button>
         </form>
         </div>
         <br>
         <?php foreach ($matchs as $user) : ?>
<div class="w-75 p-5 bg-body-tertiary border rounded-3 wrap-div users-div">
    <a href='/matches/<?php echo $user['code']; ?>'><h4><?php echo $user['code']; ?></h4></a>
          <p>Admin: <?php echo $user['admin']; ?></p>
          <p>Days: <?php echo $user['code']; ?></p>
          <a href='/profile/<?php echo $user['car_user'] ?>/view'><p>Car Owner: <?php echo $user['car_user']; ?></p></a>
          <a href='/car/<?php echo $user['car'] ?>'><p>Car Code: <?php echo $user['car']; ?></p></a>
          <a href='/profile/<?php echo $user['request_user'] ?>/view'><p>Request Owner: <?php echo $user['request_user']; ?></p></a>
          <a href='/request/<?php echo $user['request'] ?>'><p>Request Code: <?php echo $user['request']; ?></p></a>
          <p>Registered: <?php echo $user['registered'] ?></p>
          <p>Note: <?php echo $user['note'] ?></p>
</div>
       <br>
                <?php endforeach ?>
        <script src="/static/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</extra>
</body>

</html>