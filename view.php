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
?>
<div class="between">
    <h1>Documents</h1>
    <input type="text" id="searchBar" placeholder="Search..." class="box">
</div>
<?php
// Error
if (isset($_SESSION['error'])) {
    echo '<p class="error">' . $_SESSION['error'] . '</p>';
    unset($_SESSION['error']);
}
// if there are any image files
if (count($image_files) > 0) {
?>
    <form method="POST">
        <input type="hidden" value="<?= $image ?>" name="file">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <?php foreach ($image_files as $image) {
                    if (in_array($image, $array)) {
                        $x = array_search($image, $array);
                        $x = $x - 1; ?>
                        <tr>
                            <td><?= $results[$x]['documentID'] ?></td>
                            <td><?= $results[$x]['title'] ?></td>
                            <td><?= $results[$x]['date'] ?></td>
                            <td class="gap-row">
                                <a href="<?= $image ?>" class="btn blue">View</a>
                                <form method="POST">
                                    <input type="hidden" value="<?= $image ?>" name="file">
                                    <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'adder') { ?>
                                        <!-- Delete = Admin || Adder -->
                                        <button name="delete" class="btn red">Delete</button>
                                    <?php }
                                    if ($_SESSION['role'] == 'editor') { ?>
                                        <!-- Delete = Admin || Adder -->
                                        <button name="edit" class="btn black">Edit</button>
                                    <?php } ?>
                                </form>
                            </td>
                        </tr>
                <?php }
                } ?>
            </tbody>
        </table>
    </form>
<?php
}
// Load the footer
include_once 'inc/foot.php';
?>