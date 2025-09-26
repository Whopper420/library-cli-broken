<?php


class Books {
    public $id;
    public $title;
    public $author;
    public $status;

function __construct() {
    $this->id = $id;
    $this->title = $title;
    $this->author = $author;
    $this->status = $status;
}

function display() {
    echo "ID: {$this->id} // Title: ". $this->title . " // Author: " . $this->author. "// Status: " . $this->status . "\n\n";
}
function setstatus() {

}
}