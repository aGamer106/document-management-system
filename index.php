<?php
// Start the session
session_start();
// Set title
$title = 'Home';
// Load the header
include_once 'inc/head.php';
?>

<?php
if (isset($_SESSION['logged_on'])) {
    echo '<p>Welcome back ' . $_SESSION['firstName'] . ' ' . $_SESSION['lastName'] . '</p>';
}
?>
<?php
// Load the footer
include_once 'inc/foot.php';
?>