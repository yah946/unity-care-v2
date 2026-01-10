<?php
namespace app\classes;
require_once 'Model.php';
class Prescription extends Model{
    private $id;
    private $date;
    private $time;
    private Dcotor $doctor;
    private Patient $patient;
    private $reason;
    private $status;
    public function getId(){
        return $this->id;
    }
    public function getDate(){
        return $this->date;
    }
    public function setDate($date){
        $this->date=$date;
    }
    public function getTime(){
        return $this->time;
    }
    public function setTime($time){
        $this->time=$time;
    }
    public function getReason(){
        return $this->reason;
    }
    public function setReason($reason){
        $this->reason=$reason;
    }
    public function getStatus(){
        return $this->status;
    }
    public function setStatus($status){
        $this->status=$status;
    }
}