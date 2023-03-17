<?php
include_once 'model/document.php';
class DocumentContro extends Document
{
    private $userID;
    private $file;
    private $title;
    private $level;
    private $date;

    public function __construct($userID = null, $file = null, $title= null, $level = null, $date = null)
    {
        $this->userID = $userID;
        $this->file = $file;
        $this->title = $title;
        $this->level = $level;
        $this->date = $date;
    }
    public function document()
    {
        $this->saveDocumentPath($this->userID, $this->file, $this->title, $this->level, $this->date);
    }
    public function getDocument($userID = null) 
    {
        return $this->getAllDocument($userID);
    }
    public function deleteDocument($file)
    {
        $this->deleteDocumentById($file);
    }
}
