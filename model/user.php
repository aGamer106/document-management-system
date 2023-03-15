<?php
include_once 'dbh.php';
class User extends Dbh
{
    protected function inactiveUser()
    {
        $sql = 'SELECT * FROM `user` WHERE `active` = ?';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([0]);
        if ($stmt->rowCount() > 0) {
            $result = $stmt->fetchAll();
            return $result;
        }
        return 0;
    }
    protected function activateUser($userID)
    {
        $sql = 'UPDATE `user` SET `active` = ? WHERE `userID` = ?';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([1, $userID]);
    }
    protected function deleteUser($userID)
    {
        $sql = 'DELETE FROM `user` WHERE `userID` = ?';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$userID]);
    }
}
