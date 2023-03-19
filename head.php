<?php

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#000000" />
    <link rel="manifest" href="%PUBLIC_URL%/manifest.json" />
    <!-- Style sheet to reset the default -->
    <link rel="stylesheet" href="css/reset.css" />
    <!-- Main style sheet -->
    <!-- Style sheet that only apply to screen bigger than 1,000px -->
    <link
      rel="stylesheet"
      href="css/desktop.css"
      media="only screen and (min-width: 1001px)"
    />
    <script defer src="js/main.js"></script>
    <title>Kuwait-Finance-Houses</title>
    
  </head>
  <body> 
        <header class="header">
        <!-- Logged in view -->
      <nav>
        <ul>
       <span  class="sidebar" style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776; </span>
      <li class="navStyle">Home</li>
      <li class="navStyle">About Staff</li>
      <li class="navStyle">our Branches</li>
      <?php if (isset($_SESSION['logged_on'])) { ?>
        <li class="navStyle"><a href="inc/logout.php">Logout</a></li>
        <!-- Not logged in view -->
        <?php } else { ?>
          <li class="navStyle"> <a href="login.php">Login</a></li>
          <li class="navStyle"> <a href="register.php">Sign Up</a></li>
        <?php } ?>
      <div class="seach-bar-container">
      <input class="input-field" type="text" name="valueToSearch" placeholder="Search Document"><br><br>
      <input class="search-button" type="submit" name="search" value="Search">
    </div>
      </ul>
      </nav>
      </header>

      <div id="mySidenav" class="sidenav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
        <a href="#">View Document</a>
        <a href="#">Profile</a>
        <a href="#">Deactivate User</a>
        <a href="#">Account Request</a>
      </div>

    <main>