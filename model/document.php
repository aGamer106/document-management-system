<?php
include_once 'dbh.php';
class Document extends Dbh
{
    protected function saveDocumentPath($userID, $file)
    {
        $sql = 'INSERT INTO `document`(`userID`, `filePath`) VALUES (?, ?)';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$userID, $file]);
    }
}
