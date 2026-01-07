<?php

class Database {
    private $server_name = "loclahost";
    private $user_name = "root";
    private $password = "";
    private $db_name = "unity_care";
    private $conn ;
    public function getConnection(){
       $conn=new PDO("mysql:host=localhost;dbname=$this->db_name", username:$this->user_name, password:$this->password);
       try{
        if($conn){
            echo "connection success";
        }
       }catch(PDOException $err){
        echo $err->getMessage();
       }
    }
}