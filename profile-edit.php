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



<h1 style="text-align: center; background-color: grey; color: white;"> PROFILE</h1>
<form method="POST">
<div class="edit-table-styling">
<table>
      <tr>
        <th rowspan="3"> <img  class="image-wrap" src="exchangerate.jpg" alt="Pineapple" style="margin-top:20px ; margin-bottom: 20px;"><br>
        <input type="file" id="file" name="fileToUpload"  style=" margin-bottom: 20px; font-size: large;">
    </th>
        <td> <label for="email">Email</label><br>
    <input type="email" id="email" class="input-styling" name="email" value="<?= $result['email'] ?>"></td>
      </tr>
      <tr>
        <td> <label for="mobile">Mobile</label><br>
    <input type="mobile" id="mobile" class="input-styling" name="mobile" value="<?= $result['mobile'] ?>"></td>
      </tr>
      <tr>
        <td><label for="password">Confirm password</label><br>
    <input type="password" id="password" class="input-styling" name="password"></td>
      </tr>
    </table>
    <div class="update">
    <input id="submit" type="submit" value="Update" name="update">
  </div></div>
  <?php if (isset($_SESSION['error'])) {
        echo '<p>' . $_SESSION['error'] . '</p>';
        unset($_SESSION['error']);
    } ?>
  </form>
<?php
// Load the footer
include_once 'inc/foot.php';
?>