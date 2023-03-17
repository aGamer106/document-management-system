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
}
