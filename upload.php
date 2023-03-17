<?php
// Start the session
session_start();
// Only active user allowed on here
if ($_SESSION['active'] != 1) {
    header('location: login.php');
}
// Only admin/adder allowed on here
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'adder') {
    header('location: login.php');
}
// Set title
$title = 'Upload file';
// Load the header
include_once 'inc/head.php';
// Upload file
if (isset($_POST['submit'])) {
    $target_dir = "document/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check file size
    if ($_FILES["fileToUpload"]["size"] > 15000000) {
        $_SESSION['error'] = 'Sorry, your file is too large max is 15mb';
        $uploadOk = 0;
    }

    // Allow certain file formats
    if (
        $fileType != "pdf" &&
        $fileType != "doc" &&
        $fileType != "docx" &&
        $fileType != "txt" &&
        $fileType != "png" &&
        $fileType != "jpeg" &&
        $fileType != "jpg"
    ) {
        $_SESSION['error'] = 'Sorry, only pdf, doc, docx, txt, png, jpeg and jpg files are allowed';
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $_SESSION['error'] = 'Sorry, your file was not uploaded';
        // if everything is ok, try to upload file
    } else {
        $filename = rand(100000000, 1000000000000) . time() . uniqid() . rand(100000000, 1000000000000) . "." . $fileType;
        $target_file = $target_dir . $filename;
        // Check if file already exists
        if (file_exists($target_file)) {
            $_SESSION['error'] = 'Sorry, there was an error uploading your file';
            $uploadOk = 0;
        }
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            $_SESSION['error'] = 'The file ' . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . ' has been uploaded';

            // Store file path and user in database
            // Instantiate Class
            include_once 'model/document.php';
            include_once 'contro/documentContro.php';
            $document = new DocumentContro($_SESSION['userID'], $target_file, $_POST['title'], $_POST['level'], date("Y/m/d"));

            // Running the code
            $document->document();
        } else {
            $_SESSION['error'] = 'Sorry, there was an error uploading your file';
        }
    }
}
?>
<!-- Form to allow the user to upload -->
<form method="POST" enctype="multipart/form-data">
    <!-- Title -->
    <label for="title">Title</label>
    <input type="text" id="title" name="title">
    <!-- Username -->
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
    <input type="submit" value="Upload" name="submit" class="btn green">
    <!--Error  -->
    <?php if (isset($_SESSION['error'])) {
        echo '<p class="error span1">' . $_SESSION['error'] . '</p>';
        unset($_SESSION['error']);
    } ?>
</form>
<?php
// Load the footer
include_once 'inc/foot.php';
?>