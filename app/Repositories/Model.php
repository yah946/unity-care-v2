<?php
namespace app\repo;
use PDO;
class Model{
    protected static $dbname='unity_care';
    protected static $conn;
    public function getConnection(){
        if(static::$conn===null){
            static::$conn = new PDO("mysql:host=localhost;dbname=".static::$dbname, 'root', '');
        }
        return static::$conn;
    }
    public function header(){
        $sql="SELECT COLUMN_NAME
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = ?
        AND TABLE_NAME = ?
        ORDER BY ORDINAL_POSITION;";
        $stmt = static::getConnection()->prepare($sql);
        $stmt->execute([static::$dbname,'users']);
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $header = "";
        $placeholder = "";
        foreach ($columns as $column){
            $header .="$column[COLUMN_NAME], ";
            $placeholder .= "?, ";
        }
        $header =  rtrim($header,", ");
        $placeholder = rtrim($placeholder,", ");
        return $header;
    }
    public function create(){
        $stm = static::getConnection()->prepare('insert into table values ())');
        $stm->execute();
    }
    public function edit($id){
        $stm=static::getConnection()->prepare('update table set where id=?');
        $stm->execute([$id]);
        
    }
    public function delete($id){
        $stm = static::getConnection()->prepare('delete from table where id=?');
        $stm->execute([$id]);
        
    }
    public function select(){
        $stm = static::getConnection()->query('select * from table');
        $select_all = $stm->fetchAll(PDO::FETCH_ASSOC);
        // print_r($select_all);
    }
}
$test = new Model();
$test->select();