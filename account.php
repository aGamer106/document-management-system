<?php
// Start the session
session_start();
// Only admin allowed on here
if ($_SESSION['role'] != 'admin' || $_SESSION['active'] != 1) {
    header('location: login.php');
}
// Only active user allowed on here
if ($_SESSION['active'] != 1) {
    header('location: login.php');
}
// Set title
$title = 'Account Request';
// Load the header
include_once 'inc/head.php';
// Get all inactive users
// Instantiate Class
include_once 'model/user.php';
include_once 'contro/userContro.php';
$user = new UserContro();
// Activate User
if (isset($_POST['accept'])) {
    $user->acceptUser($_POST['userID']);
}
// Delete User
if (isset($_POST['decline'])) {
    $user->declineUser($_POST['userID']);
}
// Store the data
$results = $user->getAllInactiveUser();
?>
<!--Error  -->
<?php if (isset($_SESSION['error'])) {
    echo '<p>' . $_SESSION['error'] . '</p>';
    unset($_SESSION['error']);
} ?>
<?php
if ($results != 0) {
    foreach ($results as $result) {
?>
        <div class="span3">
            <!-- User Info -->
            <p>First name: <?= $result['firstName'] ?></p>
            <p>Last name: <?= $result['lastName'] ?></p>
            <p>Email: <?= $result['email'] ?></p>
            <p>Username: <?= $result['username'] ?></p>
            <p>Role: <?= $result['role'] ?></p>
            <!-- Accept / Decline -->
            <form action="<?php $_SERVER['PHP_SELF'] ?>" method="POST">
                <input type="int" value="<?= $result['userID'] ?>" name="userID" style="display: none;">
                <input type="submit" value="Accept" name="accept">
                <input type="submit" value="Decline" name="decline">
            </form>
        </div>
    <?php }
} else { ?>
    <p>No new users found</p>
<?php } ?>
<?php
// Load the footer
include_once 'inc/foot.php';
?>