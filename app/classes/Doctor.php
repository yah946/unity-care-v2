<?php
namespace app\classes;
require_once 'User.php';
class Doctor extends User{
    private $specialization;
    private Department $dept;
    public function getId(){
        return $this->id;
    }
    public function getSpecialization(){
        return $this->specialization;
    }
    public function setSpecialization($specialization){
        $this->specialization=$specialization;
    }
    // function addPerscription(){
    //     $this->dept[] = new Department()
    // }

}