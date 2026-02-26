<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Admin ACS Rides</title>
    <link rel="icon" type="image/ico" href="/static/ACS_Logo-nav.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="/static/css/styles.css" rel="stylesheet">
</head>
    <body>
         <?php
         include ('header.php');
        ?>
      <br><br><br><br>
                <div class="users-div">
           <h3 class='cream-c'>Users(<?php echo $num; ?> users)</h3>
       </div>
         <br>
         <div class="w-75 users-div">
         <form class="inline" method="get" action="/admin/users">
          <input class="form-control" id="floatingPassword"placeholder="Search" name='filter'>
          <select name='type' class='form-control' id='floatingPassword' placeholder='type'>
            <option value='email'>Email</option>
            <option value='fullname'>Fullname</option>
            <option value='nickname'>Nickname</option>
            <option value='grade_class'>Class</option>
            <option value='grade'>Grade</option>
          </select>
         <button class="btn btn-secondary w-100 py-2" type="submit">Search</button>
         </form>
         </div>
         <br>
         <?php foreach ($users as $user) : ?>
<div class="w-75 p-5 bg-body-tertiary border rounded-3 wrap-div users-div">
          <a href="/profile/<?php echo $user['email']; ?>/view"><h4>
              <?php echo $user['fullname']; ?>
          </h4></a>
          <p>Email: <?php echo $user['email']; ?></p>
          <p>Nickname: <?php echo $user['nickname']; ?></p>
          <p>Phone: <?php echo $user['phone']; ?></p>
          <p>Class: <?php echo $user['grade'] . " " . $user['grade_class']; ?></p>
</div>
       <br>
                <?php endforeach ?>
        <script src="{{ url_for('static', filename='js/script.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</extra>
</body>

</html>u