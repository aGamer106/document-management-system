<?php

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/navbar.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="/stageThree/js/main.js" defer></script>
    <title><?= $title ?></title>
</head>

<body>
    <nav>
        <input type="checkbox" id="check">
        <label for="check" class="checkbtn">
            <i class="fas fa-bars"></i>
        </label>
        <label class="logo">Financing</label>
        <ul>
            <li><a class="active" href="index.php">Home</a></li>
        </ul>
            <!-- Logged in view -->
        <?php if (isset($_SESSION['logged_on'])) {
            if ($_SESSION['role'] == 'admin') { ?>
                <!-- Admin -->
                <a href="account.php">Accounts</a>
                <a href="users.php">Users</a>
            <?php }
            if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'adder') { ?>
                <!-- Admin/Adder -->
                <a href="upload.php">Upload</a>
            <?php } ?>
            <ul>
                <li><a href="view.php">View</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="inc/logout.php">Logout</a></li>
            </ul>
            <!-- Not logged in view -->
        <?php } else { ?>
            <ul>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        <?php } ?>
    </nav>
    <div id="below_header"></div>
    <main class="wrapper grid">