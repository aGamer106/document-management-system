<?php
// Start the session
session_start();
// Only admin/view allowed on here
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'viewer' && $_SESSION['role'] != 'adder') {
    header('location: login.php');
}
// Instantiate Class
include_once 'model/document.php';
include_once 'contro/documentContro.php';
$document = new DocumentContro();
// Delete document
if (isset($_POST['delete'])) {
    $filePath = $_POST['file'];
    $document->deleteDocument($filePath);
    if (file_exists($filePath)) {
        if (unlink($filePath)) {
            $_SESSION['error'] = 'File deleted';
        } else {
            $_SESSION['error'] = 'Error deleting file';
        }
    } else {
        $_SESSION['error'] = 'File does not exist';
    }
}
// Adder can only view files they uploaded
if ($_SESSION['role'] == 'adder') {
    $results = $document->getDocument($_SESSION['userID']);
}
// Admin & Viewer can view all the documents
if ($_SESSION['role'] != 'adder') {
    $results = $document->getDocument();
}
// Store all file path into array
$array[] = null;
foreach ($results as $result) {
    $array[] = $result['filePath'];
}
$dir_path = 'document/';
// retrieve all files in the specified directory path
$image_files = glob($dir_path . '*.{pdf,doc,docx,txt,png,jpeg,jpg}', GLOB_BRACE);
// Set title
$title = 'View files';
// Load the header
include_once 'inc/head.php';
// Error
if (isset($_SESSION['error'])) {
    echo '<p class="error span1">' . $_SESSION['error'] . '</p>';
    unset($_SESSION['error']);
}
// if there are any image files
if (count($image_files) > 0) {
    // loop through the files
    foreach ($image_files as $image) {
        if (in_array($image, $array)) {
            $x = array_search($image, $array);
            $x = $x - 1; ?>
            <!-- Check if the file is also in array -->
            <ul class="span3">
                <form method="POST">
                    <li>Document ID: <?= $results[$x]['documentID'] ?></li>
                    <li>Document Title: <?= $results[$x]['title'] ?></li>
                    <li>Document Level<?= $results[$x]['level'] ?></li>
                    <li>Upload Date: <?= $results[$x]['date'] ?></li>
                    <a href="<?= $image ?>" class="btn green">View</a>
                    <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'adder') { ?>
                        <input type="hidden" value="<?= $image ?>" name="file">
                        <!-- Submit -->
                        <input type="submit" value="Delete" name="delete" class="btn red">
                </form>
            <?php } ?>
            </ul>
<?php }
    }
}
// Load the footer
include_once 'inc/foot.php';
?>