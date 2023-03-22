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
    protected function getDocumentByPath($filePath)
    {
        $sql = 'SELECT * FROM `document` WHERE `filePath` = ?';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$filePath]);
        $result = $stmt->fetch();
        return $result;
    }
    protected function updateDocumentByID($userID, $file, $title, $level, $date, $documentID)
    {
        $sql = 'UPDATE `document` SET `editorID` = ?, `filePath` = ?, `title` = ?, `level` = ?, `editDate` = ? WHERE `documentID` = ?';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$userID, $file, $title, $level, $date, $documentID]);
        header('location: view.php');
    }
    protected function updateDocumentByIDNoFile($userID, $title, $level, $date, $documentID)
    {
        $sql = 'UPDATE `document` SET `editorID` = ?, `title` = ?, `level` = ?, `editDate` = ? WHERE `documentID` = ?';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$userID, $title, $level, $date, $documentID]);
        header('location: view.php');
    }
}
