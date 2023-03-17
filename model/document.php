<?php
include_once 'dbh.php';
class Document extends Dbh
{
    protected function saveDocumentPath($userID, $file, $title, $level, $date)
    {
        $sql = 'INSERT INTO `document`(`userID`, `filePath`, `title`, `level`, `date`) VALUES (?, ?, ?, ?, ?)';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$userID, $file, $title, $level, $date]);
    }
    protected function getAllDocument($userID = null)
    {
        if ($userID == null) {
            $sql = 'SELECT * FROM `document` ORDER BY `documentID` DESC';
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();
            return $result;
        } else {
            $sql = 'SELECT * FROM `document` WHERE `userID` = ? ORDER BY `documentID` DESC';
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$userID]);
            $result = $stmt->fetchAll();
            return $result;
        }
    }
    protected function deleteDocumentById($file)
    {
        $sql = 'DELETE FROM `document` WHERE `filePath` = ?';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$file]);
    }
}