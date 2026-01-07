<?php
namespace app\classes;
require_once 'Model.php';
class Medication extends Model{
    private $id;
    private $name;
    private $instruction;
    public function getId(){
        return $this->id;
    }
    public function getName(){
        return $this->name;
    }
    public function setName($name){
        $this->name=$name;
    }
    public function getInstruction(){
        return $this->instruction;
    }
    public function setInstruction($inst){
        $this->instruction=$inst;
    }
}