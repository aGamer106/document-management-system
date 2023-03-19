<?php
// Start the session
session_start();
// Only admin/adder allowed on here
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'adder') {
    header('location: login.php');
}
// Only active user allowed on here
if ($_SESSION['active'] != 1) {
    header('location: login.php');
}
// Set title
$title = 'Users';
// Load the header
include_once 'inc/head.php';
// Instantiate Class
include_once 'model/user.php';
include_once 'contro/userContro.php';
$user = new UserContro();
if (isset($_POST['activate'])) {
    $user->acceptUser($_POST['userID']);
}
if (isset($_POST['deactivate'])) {
    $user->deactive($_POST['userID']);
}
$results = $user->getAllUser();
?>




<div class="user-table-container">
  <input type="text" id="searchBar" placeholder="Search...">
  <table class="user-table-styling">
      <thead>
          <tr>
              <th>User ID</th>
              <th>Name</th>
              <th>Username</th>
              <th>Email</th>
              <th></th>
          </tr>
      </thead>
      <tbody>
          <?php foreach ($results as $result) { ?>
              <tr>
                  <td><?= $result['userID'] ?></td>
                  <td><?= $result['firstName'] . ' ' . $result['lastName'] ?></td>
                  <td><?= $result['username'] ?></td>
                  <td><?= $result['email'] ?></td>
                  <td>
                      <form method="POST">
                          <input type="hidden" name="userID" value="<?= $result['userID'] ?>">
                          <?php if ($result['active'] == 0) { ?>
                              <input type="submit"  id="accept" value="Activate" name="activate">
                          <?php } else { ?>
                              <input type="submit"  id="decline" value="De-activate" name="deactivate">
                          <?php } ?>
                      </form>
                  </td>
              </tr>
          <?php } ?>
      </tbody>
  </table>
</div>
<?php
// Load the footer
include_once 'inc/foot.php';
?>