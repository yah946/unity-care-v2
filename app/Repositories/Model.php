<?php
// namespace app\repo;
namespace app\repo;
use PDO;
class Model{
    protected static $dbname='unity_care';
    protected static $conn;
    protected $table = 'users';
    public function getConnection(){
        if(static::$conn===null){
            static::$conn = new PDO("mysql:host=localhost;dbname=".static::$dbname, 'root', '');
        }
        return static::$conn;
    }
    public function getHeader(){
        $sql="SELECT COLUMN_NAME
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = \"'unity_care'\"
        AND TABLE_NAME = \"$this->table\"
        ORDER BY ORDINAL_POSITION;";
        $columns = static::getConnection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        $header = "";
        foreach ($columns as $column){
            $header .="$column[COLUMN_NAME], ";
        }
        $header = rtrim($header,", ");
        return $header;
    }
    public function getPlaceholder(){
        $headers = explode(', ',$this->getHeader());
        $placeholder = '';
        foreach($headers as $header){
            $placeholder.='?, ';
        }
        $placeholder = rtrim($placeholder,", ");
        return $placeholder;
    }
    public function create($obj){
        // $stm = static::getConnection()->prepare("insert into $this->table values (".$this->getPlaceholder()."))");
        // $stm->execute();
        
        echo $this->getPlaceholder();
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
// $test->create();
$test->getHeader();
