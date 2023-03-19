<?php
// Start the session
session_start();
// Only none logged on user can view this page
if (isset($_SESSION['logged_on'])) {
    header('location: index.php');
}
// Check if user reached by POST method
if (isset($_POST['register'])) {
    // Grab data
    $username = $_POST['username'];
    $password = $_POST['password'];
    $passwordConfirm = $_POST['passwordConfirm'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $role = $_POST['role'];

    // Instantiate Class
    include_once 'model/register.php';
    include_once 'contro/registerContro.php';
    $register = new registerContro($username, $password, $passwordConfirm, $firstName, $lastName, $email, $mobile, $role);

    // Running the code
    $register->register();

    // Redirect if successful
    header('location: login.php');
}
// Set title
$title = 'Register';
// Load the header
include_once 'inc/head.php';
?>
<form action="<?php $_SERVER['PHP_SELF'] ?>" method="POST"  id="Login-form-design" class="registration">
    <!-- Username -->
    <label for="username">Username</label><br>
    <input type="text" id="username" name="username" required><br>
    <!-- Password  -->
    <label for="password">Password</label><br>
    <input type="password" id="password" name="password" required><br>
    <!-- Password Confirm -->
    <label for="passwordConfirm">Password Confirm</label><br>
    <input type="password" id="passwordConfirm" name="passwordConfirm" required><br>
    <!-- First Name -->
    <label for="firstName">First Name</label><br>
    <input type="text" id="firstName" name="firstName" required><br>
    <!-- Last Name -->
    <label for="lastName">Last Name</label><br>
    <input type="text" id="lastName" name="lastName" required><br>
    <!-- Email -->
    <label for="email">Email</label><br>
    <input type="email" id="email" name="email" required><br>
    <!-- Mobile -->
    <label for="mobile">Mobile</label><br>
    <input type="number" id="mobile" name="mobile" required><br>
    <!-- Role -->
    <label required for="role">Role</label><br>
    <select id="role" name="role">
        <option>Editor</option>
        <option>Viewer</option>
        <option>Adder</option>
        <option>Admin</option>
    </select><br>
    <!-- Submit -->
    <button type="submit" id="submit" name="register" style="margin-bottom:5px"value="Reset form" onclick="myFunction()">Register</button><br>
    <p id="error" style="margin-bottom:200px"></p>
    <!--Error  -->
    <?php if (isset($_SESSION['error'])) {
        echo $_SESSION['error'];
        unset($_SESSION['error']);
    } ?>
</form>
<?php
// Load the footer
include_once 'inc/foot.php';
?>