<?php
include_once 'model/user.php';
class UserContro extends User
{
    public function getAllInactiveUser()
    {
        return $this->inactiveUser();
    }
    public function acceptUser($userID)
    {
        $this->activateUser($userID);
        $_SESSION['error'] = 'User ' . $userID . ' activated';
    }
    public function declineUser($userID)
    {
        $this->deleteUser($userID);
        $_SESSION['error'] = 'User ' . $userID . ' deleted';
    }
}
