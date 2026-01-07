<?php
namespace app\classes;
require_once 'Model.php';
class Department extends Model{
    private $id;
    private $name;
    private $location;
    public function getId(){
        return $this->id;
    }
    public function getName(){
        return $this->name;
    }
    public function setName($name){
        $this->name=$name;
    }
    public function getLocation(){
        return $this->location;
    }
    public function setLocation($location){
        $this->location=$location;
    }
}