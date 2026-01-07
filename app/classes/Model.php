<?php
namespace app\classes;
class Model{
    protected static $conn;
    public static function connection(){
        if(static::$conn===null){
            static::$conn=new PDO("mysql:host=localhost;dbname=unity_care", "root", "");
        }
        return static::$conn;
    }
    public function create(){
        // $stm = static::$conn()->prepare('insert into table values ())');
        // $stm->execute();
    }
    public function edit($id){
        // $stm=static::$conn()->prepare('update table set where id=?');
        // $stm->execute([$id]);
        
    }
    public function delete($id){
        // $stm = static::$conn()->prepare('delete from table where id=?');
        // $stm->execute([$id]);
        
    }
}