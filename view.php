<?php
// Start the session
session_start();
// Logged on user allowed here
if (!isset($_SESSION['logged_on'])) {
    header('location: login.php');
}
// Only active user allowed on here
if ($_SESSION['active'] != 1) {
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
// Edit document
if (isset($_POST['edit'])) {
    $filePath = $_POST['file'];
    header('location: edit.php?filePath=' . $filePath);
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
// retrieve all files in the specified directory path
$dir_path = 'document/';
$image_files = glob($dir_path . '*.{pdf,doc,docx,txt,png,jpeg,jpg}', GLOB_BRACE);
// Set title
$title = 'View files';
// Load the header
include_once 'inc/head.php';
// Error
if (isset($_SESSION['error'])) {
    echo '<p>' . $_SESSION['error'] . '</p>';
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
  <div class="view-styling-container">
    <form method="POST"  class="view-styling">
      <div class="document-information-styling"> 
        <table style="width: 100%;">
      <input type="hidden" value="<?= $image ?>" name="file">
      <tr><strong><td>Document ID:</td></strong> <td>  <?= $results[$x]['documentID'] ?></td></tr>
        <tr><strong><td>Document Title:</td></strong> <td> <?= $results[$x]['title'] ?></td></tr>
          <tr><strong><td>Document Level:</td></strong> <td><?= $results[$x]['level'] ?></td></tr>
            <tr><strong><td>Upload Date:</td></strong>  <td><?= $results[$x]['date'] ?></td></tr>
    </table>
      </div><br>

                    <div class="flex-btn">
      <a  id="view-btn" href="<?= $image ?>">View</a>
                    <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'adder') { ?>
                        <!-- Delete = Admin || Adder -->
                        <input id="decline" type="submit" value="Delete" name="delete"> 
                    <?php }
                    if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'editor') { ?>
                        <!-- Delete = Admin || Adder -->
                        <input type="submit"  id="edit"  value="Edit" name="edit">
                    <?php } ?>
                    </div> 
                </form>
                    </div>
<?php }
    }
}
// Load the footer
include_once 'inc/foot.php';
?>