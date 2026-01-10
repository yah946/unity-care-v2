<?php
namespace app\classes;
require_once 'Model.php';
class Prescription {
    private $id;
    private $date;
    private Doctor $doctor;
    private Patient $patient;
    private Medication $medication;
    private $dosage_instruction;
    public function getId(){
        return $this->id;
    }
    public function getDate(){
        return $this->date;
    }
    public function setDate($date){
        $this->date=$date;
    }
    public function getDosageInstruction(){
        return $this->dosage_instruction;
    }
    public function setDosageInstruction($dosage_inst){
        $this->dosage_instruction=$dosage_inst;
    }
}