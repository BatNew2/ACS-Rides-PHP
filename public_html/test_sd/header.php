<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Passion+One&display=swap" rel="stylesheet">
    <link href="/static/css/styles.css" rel="stylesheet">
<nav class="navbar navbar-expand-lg bg-body-tertiary navbar-custom bottom-border">
    <div class="container-fluid">
      <a href="/"><img style="height:6vh" src="/static/ACS_Logo-nav.png" alt="ACS Rides brand icon"></a>
      <button class="navbar-toggler collapsed d-flex d-lg-none flex-column justify-content-around" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="toggler-icon top-bar"></span>
        <span class="toggler-icon middle-bar"></span>
        <span class="toggler-icon bottom-bar"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link cream" aria-current="page" href="/">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link cream" href="/about">About</a>
          </li>
          <li class='nav-item'>
          <a class="nav-link cream" href="/contact-us">Contact Us</a>
          </li>
          </ul>
<?php 
          if (isset($username)) {
            echo '        <div class="nav-item dropdown btn btn-dark">
            <div class="inline">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"></path>
    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"></path>
  </svg><invisible-black>_</invisible-black>Account </a>
              <ul class="dropdown-menu cream-bg">
                <li><a class="dropdown-item" href="/profile">Profile</a></li>
                <li><a class="dropdown-item" href="/dashboard">Dashboard</a></li>
                <li><a class="dropdown-item" href="/admin">Admin</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="/logout">Log out</a></li>
              </ul>
            </div>
          </div>';
          } else {
            if (isset($current)) {
              if ($current == 'login') {
                echo '<a href="/signup" class=""><button class="btn btn-cream txt-green">Sign up</button></a>';
              }
              elseif ($current == 'signup') {
                echo '<a href="/login"><button class="btn btn-cream txt-green">Login</button></a>';
              }
              elseif ($current == 'verify') {
                echo '';
              }
            }
            else {
              echo '<a href="/signup" class=""><button class="btn btn-cream txt-green">Sign up</button></a>';
              echo '<invisible-red>Hi</invisible-red>';
              echo '<a href="/login"><button class="btn btn-cream txt-green">Login</button></a>';
          }
        }
        ?>
      <hr>
      </div>
    </div>
  </nav>