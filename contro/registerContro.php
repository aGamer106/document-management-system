<?php
include_once 'model/register.php';
class RegisterContro extends Register
{
    private $username;
    private $password;
    private $passwordConfirm;
    private $firstName;
    private $lastName;
    private $email;
    private $mobile;
    private $role;

    public function __construct($username, $password, $passwordConfirm, $firstName, $lastName, $email, $mobile, $role)
    {
        $this->username = strtolower($username);
        $this->password = $password;
        $this->passwordConfirm = $passwordConfirm;
        $this->firstName = strtolower($firstName);
        $this->lastName = strtolower($lastName);
        $this->email = strtolower($email);
        $this->mobile = $mobile;
        $this->role = strtolower($role);
    }

    public function register()
    {
        // Get user register information if any
        $result = $this->getUserInfoByUsername($this->username);

        // Check all field are filled
        if (empty($this->username) || empty($this->password) || empty($this->passwordConfirm) || empty($this->firstName) || empty($this->lastName) || empty($this->email) || empty($this->mobile) || empty($this->role)) {
            $_SESSION['error'] = 'Please make sure all field are filled';
            header('location: ../register.php');
            exit();
        }

        // Verify that the password matches
        if ($this->password != $this->passwordConfirm) {
            $_SESSION['error'] = 'Password not matching';
            header('location: ../register.php');
            exit();
        }

        $this->registerUser($this->username, $this->password, $this->firstName, $this->lastName, $this->email, $this->mobile, $this->role);
    }
}
