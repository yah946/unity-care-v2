<?php
namespace app\classes;
require_once 'User.php';
class Patient extends User{
    private $gender;
    private $phone;
    private $date_of_birth;
    private $address;
    public function __construct($id,$f_name,$l_name,$username,$e,$passwd,$gender,$phone,$date_of_birth,$address) {
        parent::__construct($id,$f_name,$l_name,$username,$e,$passwd);
        $this->gender = $gender;
        $this->phone = $phone;
        $this->date_of_birth = $date_of_birth;
        $this->address = $address;
    }
    public function getId(): mixed{
        return $this->id;
    }
    public function getGender(){
        return $this->gender;
    }
    public function setGender($gender){
        $this->gender=$gender;
    }
    public function getPhone(){
        return $this->phone;
    }
    public function setPhone($phone){
        $this->phone=$phone;
    }
    public function getDateOfBirth(){
        return $this->date_of_birth;
    }
    public function setDateOfBirth($date_of_birth){
        $this->date_of_birth=$date_of_birth;
    }
    public function getAddress(){
        return $this->address;
    }
    public function setAddress($address){
        $this->address=$address;
    }
}