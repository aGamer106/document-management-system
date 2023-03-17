<?php
include_once 'model/document.php';
class DocumentContro extends Document
{
    private $userID;
    private $file;

    public function __construct($userID, $file)
    {
        $this->userID = $userID;
        $this->file = $file;
    }
    public function document()
    {
        $this->saveDocumentPath($this->userID, $this->file);
    }
}
