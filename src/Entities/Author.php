<?php


class Author
{

    private $id;

    private $name;

    private $email;

    public function __construct($id,$name,$email) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    public function getauthorID(){
       return $this->id;
    }

    public function getauthorName(){
       return $this->name;
    }
    public function getauthorEmail(){
       return $this->email;
    }

}