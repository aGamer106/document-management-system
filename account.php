<?php
// Start the session
session_start();
// Only admin allowed on here
if ($_SESSION['role'] == 'admin' && $_SESSION['active'] == 1) {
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
    echo $_SESSION['error'];
    unset($_SESSION['error']);
} ?>
<?php
if ($results != 0) {
    foreach ($results as $result) {
?>
 
    <div class="request-page-styling">
        <div class="span3">
            <!-- User Info -->
            <p><strong style="padding-right: 10px; font-size: x-large;">First name:</strong> <?= $result['firstName'] ?></p>
            <p><strong style="padding-right: 10px; font-size: x-large;">Last name:</strong> <?= $result['lastName'] ?></p>
            <p><strong style="padding-right: 10px; font-size: x-large;">Email-Adress:</strong> <?= $result['email'] ?></p>
            <p><strong style="padding-right: 10px; font-size: x-large;">Username:</strong> <?= $result['username'] ?></p>
            <p><strong style="padding-right: 10px; font-size: x-large;">Role:</strong><?= $result['role'] ?></p>
    </div>
            <!-- Accept / Decline -->
            <form action="<?php $_SERVER['PHP_SELF'] ?>" method="POST" class="action-btn">
                <input type="int" value="<?= $result['userID'] ?>" name="userID" style="display: none;">
                <input type="submit"  id="accept" value="Accept" name="accept">
                <input type="submit"  id="decline" value="Decline" name="decline">
            </form>
        </div>
    <?php }
} else { ?>
    <p class="no-request">No new users found</p>
<?php } ?>
<?php
// Load the footer
include_once 'inc/foot.php';
?>