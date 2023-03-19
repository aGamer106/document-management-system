<?php
// Start the session
session_start();
$edit = true;
$title = 'Edit file';
// Only admin/editor allowed on here
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'editor') {
    header('location: login.php');
}
// Only active user allowed on here
if ($_SESSION['active'] != 1) {
    header('location: login.php');
}
// Check if they got here by GET
if (!$_GET['filePath']) {
    header('location: login.php');
}
// Store the file path from GET
$filePath = $_GET['filePath'];
// Check they got here by POST
if (isset($_POST['update'])) {
    $newTitle = $_POST['title'];
    $newLevel = $_POST['level'];
    $documentID = $_POST['documentID'];
    if ($_POST['newFile'] == 'yes') {
        include_once 'inc/upload.php';
    } else {
        $newDocument = $filePath;
        // Instantiate Class
        include_once 'model/document.php';
        include_once 'contro/documentContro.php';
        $document = new DocumentContro();
        // Running the code
        $document->updateDocumentNoFile($_SESSION['userID'], $_POST['title'], $_POST['level'], date("Y/m/d"), $documentID);
    }
}
// Instantiate Class
include_once 'model/document.php';
include_once 'contro/documentContro.php';
$document = new DocumentContro();
// Get all of the document info
$file = $document->getDocumentPath($filePath);
// Load the header
include_once 'inc/head.php';
// retrieve all files in the specified directory path
$dir_path = 'document/';
$myFiles = glob($dir_path . '*.{pdf,doc,docx,txt,png,jpeg,jpg}', GLOB_BRACE);
foreach ($myFiles as $myFile) {
    $new_array = array();
    $new_array[] = $filePath;
    if (in_array($myFile, $new_array)) {
?>
 <div class="title"><h3>Update Document</h3></div>
 <form method="POST" enctype="multipart/form-data">
    <div id="Upload-page" class="registration">
      <div class="current-document"> <a href="<?= $filePath ?>">View current document</a> </div><br><br><br>
    <input type="hidden" name="documentID" value="<?= $file['documentID'] ?>"><br>
    <label for="title">Title</label><br>
    <input type="text" value="<?= $file['title'] ?>" name="title" id="title"><br>
    <label for="level">level</label><br>
    <select id="level" name="level" >
        <option>low</option>
        <option>mid</option>
        <option>high</option>
    </select><br>
    <label for="newFile">Are you updating the file as well?</label><br>
    <select id="newFile" name="newFile"  style="margin-bottom:50px ;">
        <option>Yes</option>
        <option>No</option>
    </select><br>
    <input type="file" id="file" name="fileToUpload"><br>
    <button type="submit"  name="submit" id="submit">Update</button>
    <?php if (isset($_SESSION['error'])) {
                echo '<p>' . $_SESSION['error'] . '</p>';
                unset($_SESSION['error']);
            } ?>
    </div>
</form>


<?php
    }
}
// Load the footer
include_once 'inc/foot.php';
?>