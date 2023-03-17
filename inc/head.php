<?php

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/mobile.css" media="only screen and (max-width: 1000px)">
    <link rel="stylesheet" href="css/desktop.css" media="only screen and (min-width: 1000px)">
    <title><?= $title ?></title>
</head>

<body>
    <header class="wrapper">
        <a href="index.php">Home</a>
        <!-- Logged in view -->
        <?php if (isset($_SESSION['logged_on'])) {
            if ($_SESSION['role'] == 'admin') { ?>
                <!-- Admin -->
                <a href="account.php">Accounts</a>
            <?php }
            if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'adder') { ?>
                <!-- Admin/Adder -->
                <a href="upload.php">Upload</a>
            <?php }
            if ($_SESSION['role'] != 'editor') { ?>
                <!-- Edit cannot see this link -->
                <a href="view.php">View</a>
            <?php } ?>
            <a href="inc/logout.php">Logout</a>
            <!-- Not logged in view -->
        <?php } else { ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php } ?>
    </header>
    <main class="wrapper grid">