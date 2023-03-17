<?php
// Start the session
session_start();
if (!isset($_SESSION['logged_on'])) {
    header('location: login.php');
}
// Set title
$title = 'Profile';
// Load the header
include_once 'inc/head.php';
// Instantiate Class
include_once 'model/user.php';
include_once 'contro/userContro.php';
$user = new UserContro();
$result = $user->getUser($_SESSION['userID']);
?>
<p>User ID: <?= $result['userID'] ?></p>
<p>Username: <?= $result['username'] ?></p>
<p>First Name: <?= $result['firstName'] ?></p>
<p>Last Name: <?= $result['lastName'] ?></p>
<p>Email: <?= $result['email'] ?></p>
<p>Mobile: <?= $result['mobile'] ?></p>
<p>Role: <?= $result['role'] ?></p>
<p>Active: <?= $result['active'] ?></p>
<a href="profile-edit.php">Edit</a>
<?php
// Load the footer
include_once 'inc/foot.php';
?>