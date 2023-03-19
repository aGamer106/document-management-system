<?php
// Start the session
session_start();
if (!isset($_SESSION['logged_on'])) {
    header('location: login.php');
}
// Set title
$title = 'Profile';
// Load the header
include_once 'inc/head.php';
// Instantiate Class
include_once 'model/user.php';
include_once 'contro/userContro.php';
$user = new UserContro();
$result = $user->getUser($_SESSION['userID']);
?>
 <h1 style="text-align: center; background-color: grey; color: white;"> PROFILE</h1>
    <div class="profile-styling-container">
        <div class="profile-image-styling">
            <img  class="image-wrap" src="exchangerate.jpg" alt="Pineapple"><br>
        </div>
     
        <div class="user-info">
          <table>
  <tr><strong style="padding-right: 20px; font-size: x-large;"><td>User ID</td></strong> <td><?= $result['userID'] ?></td></tr>
  <tr><strong style="padding-right: 20px; font-size: x-large;"><td>Username</td> </strong> <td><?= $result['username'] ?></td></tr>
  <tr><strong style="padding-right: 20px; font-size: x-large;"><td>Fisrt Name</td></strong> <td><?= $result['firstName'] ?></td></tr>
  <tr><strong style="padding-right: 20px; font-size: x-large;"><td>Last Name</td></strong><td><?= $result['lastName'] ?></td></tr>
  <tr><strong style="padding-right: 20px; font-size: x-large;"><td>Email</td></strong> <td> <?= $result['email'] ?></td></tr>
  <tr><strong style="padding-right: 20px; font-size: x-large;"><td>Mobile</td></strong> <td> <?= $result['mobile'] ?></td> </tr>
  <tr><strong style="padding-right: 20px; font-size: x-large;"><td>Role</td></strong> <td> <?= $result['role'] ?></td> </tr>
</table>
  <div id="profile-edit" ><p> <a href="profile-edit.php">Edit</a></p></div>
    </div>
    </div></div>

<?php
// Load the footer
include_once 'inc/foot.php';
?>