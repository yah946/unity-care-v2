<?php
namespace app\classes;
require_once 'Model.php';
class User{
    protected $id;
    protected $first_name;
    protected $last_name;
    protected $username;
    protected $email;
    protected $password;
    protected $role;
    public function __construct($id,$f_name,$l_name,$username,$e,$passwd){
        $this->first_name = $f_name;
        $this->last_name = $l_name;
        $this->username = $username;
        $this->email = $e;
        $this->password = $passwd;
    }
    public function getId(){
        return $this->id;
    }
    public function getFirstName(){
        return $this->first_name;
    }
    public function setFirstName($f_name){
        $this->first_name=$f_name;
    }
    public function getLastName(){
        return $this->last_name;
    }
    public function setLastName($l_name){
        $this->last_name=$l_name;
    }
    public function getUsername(){
        return $this->username;
    }
    public function setUsername($username){
        $this->username=$username;
    }
    public function getEmail(){
        return $this->email;
    }
    public function setEmail($email){
        $this->email=$email;
    }
    public function getPassword(){
        return $this->password;
    }
    public function setPassword($password){
        $this->password=$password;
    }
    public function getRole(){
        return $this->role;
    }
    public function setRole($role){
        $this->role=$role;
    }
}