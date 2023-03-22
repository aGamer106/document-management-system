<?php
include_once 'dbh.php';
class Register extends Dbh
{
    protected function getUserInfoByUsername($username)
    {
        $sql = 'SELECT `userId`, `username` FROM `user` WHERE `username` = ?';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$username]);
        $result = $stmt->fetch();
        return $result;
    }

    protected function registerUser($username, $password, $firstName, $lastName, $email, $mobile, $role)
    {
        $sql = 'INSERT INTO `user`(`username`, `password`, `firstName`, `lastName`, `email`, `mobile`, `role`) VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$username, $password, $firstName, $lastName, $email, $mobile, $role]);
    }
}
