<?php
namespace app\classes;
require_once 'User.php';
class Dcotor extends User{
    private $specialization;
    public function getId(){
        return $this->id;
    }
    public function getSpecialization(){
        return $this->specialization;
    }
    public function setFirstName($specialization){
        $this->specialization=$specialization;
    }
}