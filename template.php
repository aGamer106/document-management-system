<?php
// Start the session
session_start();
// Only admin/adder allowed on here
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'adder') {
    header('location: login.php');
}
// Only active user allowed on here
if ($_SESSION['active'] != 1) {
    header('location: login.php');
}
// Set title
$title = 'Upload file';
// Load the header
include_once 'inc/head.php';
?>
<?php
// Load the footer
include_once 'inc/foot.php';
?>