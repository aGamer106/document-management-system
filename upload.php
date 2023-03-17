<?php
// Start the session
session_start();
$edit = false;
// Set title
$title = 'Upload file';
// Only active user allowed on here
if ($_SESSION['active'] != 1) {
    header('location: login.php');
}
// Only admin/adder allowed on here
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'adder') {
    header('location: login.php');
}
// Load the header
include_once 'inc/head.php';
// Upload file
if (isset($_POST['submit'])) {
    include_once 'inc/upload.php';
}
?>
<!-- Form to allow the user to upload -->
<form method="POST" enctype="multipart/form-data">
    <!-- Title -->
    <label for="title">Title</label>
    <input type="text" id="title" name="title">
    <!-- Level -->
    <label for="level">level</label>
    <select id="level" name="level">
        <option>low</option>
        <option>mid</option>
        <option>high</option>
    </select>
    <!-- File -->
    <label for="file">File</label>
    <input type="file" id="file" name="fileToUpload">
    <!-- Submit -->
    <input type="submit" value="Upload" name="submit">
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