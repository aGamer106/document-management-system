<?php
include_once 'model/document.php';
class DocumentContro extends Document
{
    private $userID;
    private $file;
    private $title;
    private $level;
    private $date;

    public function __construct($userID, $file, $title, $level, $date)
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
}
