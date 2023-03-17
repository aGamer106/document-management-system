<?php
// Start the session
session_start();
if (!isset($_SESSION['logged_on'])) {
    header('location: login.php');
}
// Set title
$title = 'Upload file';
// Load the header
include_once 'inc/head.php';
include_once 'model/user.php';
include_once 'contro/userContro.php';
$user = new UserContro();
$result = $user->getUser($_SESSION['userID']);
if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $user->update($username, $password, $email, $mobile);
    header('location: profile.php');
}
?>
<form method="POST">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= $result['username'] ?>">
    <!-- Email  -->
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= $result['email'] ?>">
    <!-- Mobile  -->
    <label for="mobile">Mobile</label>
    <input type="mobile" id="mobile" name="mobile" value="<?= $result['mobile'] ?>">
    <!-- Password  -->
    <label for="password">Confirm password</label>
    <input type="password" id="password" name="password">
    <!-- Submit -->
    <input type="submit" value="Update" name="update">
    <!--Error  -->
    <?php if (isset($_SESSION['error'])) {
        echo '<p>' . $_SESSION['error'] . '</p>';
        unset($_SESSION['error']);
    } ?>
</form>
<?php
// Load the footer
include_once 'inc/foot.php';
?>