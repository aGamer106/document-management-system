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
// if there are any image files
if (count($image_files) > 0) {
?>
    <!-- loop through the files -->
    <?php foreach ($image_files as $image) {
        if (in_array($image, $array)) {
            $x = array_search($image, $array);
            $x = $x - 1; ?>
            <!-- Check if the file is also in array -->
            <ul class="span3">
                <li>Document ID: <?= $results[$x]['documentID'] ?></li>
                <li>Document Title: <?= $results[$x]['title'] ?></li>
                <li>Document Level<?= $results[$x]['level'] ?></li>
                <li>Upload Date: <?= $results[$x]['date'] ?></li>
                <li><a href="<?= $image ?>">View</a></li>
            </ul>
    <?php }
    } ?>
<?php
}
// Load the footer
include_once 'inc/foot.php';
?>