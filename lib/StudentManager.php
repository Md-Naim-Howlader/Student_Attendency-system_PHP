<?php
include "Database.php";
include "DataValidation.php";

class StudentManager {
    private $db;
    private $fv;

    public function __construct() {
        $this->db = new Database();
        $this->fv = new DataValidation();

    }
    public function getAllStudent() {
        $sql  = "SELECT * FROM tbl_student";
        $students = $this->select($sql);
        return $students;


    }
    public function addStudent($data) {
        $name = $this->fv->validation($data['name']);
        $roll = $this->fv->validation($data['roll']);
        $curentDate = date("Y-m-d");

        if(empty($name) || empty($roll)) {
            return "<span class='alert alert-danger p-3 rounded w-50 d-block'>Field Must not be Empty !</span>";
        } else if(strlen($name) < 2) {
            return "<span class='alert alert-danger p-3 rounded w-50 d-block'>Name Must be atleast 2 charecters !</span>";
        } else {
            $query = "INSERT INTO tbl_student(name, roll) VALUES(:name, :roll)";
            $res = $this->db->pdo->prepare($query);
            $res->bindValue(":name", $name);
            $res->bindValue(":roll", $roll);
            $result1 = $res->execute();

            //tbl_attendence

            $query2 = "INSERT INTO tbl_attendence(roll) VALUES(:roll)";
            $res2 = $this->db->pdo->prepare($query2);
            $res2->bindValue(":roll", $roll);
            $result2 = $res2->execute();
            if($result1 && $result2) {
                return "<span class='al
                ert alert-success p-3 rounded w-50 d-block'>Success: Student added Successfully !</span>";
            } else {
                return "<span class='alert alert-danger p-3 rounded w-50 d-block'>Error: Student not inserted !</span>";
            }
        }

    }


    public function attendStudent($attend = array()) {
    $curentDate = date("Y-m-d");

    // check roll missing

    $cQuery = "SELECT roll FROM tbl_student";
    $getAllRoll = $this->select($cQuery);
    $missingRolls = [];

    foreach ($getAllRoll as $roll) {
        if(!isset($attend[$roll[0]])){
            $missingRolls[] = $roll[0];
        }

    }

    if(!empty($missingRolls)) {
        $missingStr = implode(", ", $missingRolls);
        return "<span class='alert alert-danger p-3 rounded w-100 d-block'>Error: Attendance missing for roll: $missingStr</span>";
    }

    // Check if attendance already taken today
    $query = "SELECT DISTINCT att_time FROM tbl_attendence WHERE att_time = :today";
    $res = $this->db->pdo->prepare($query);
    $res->bindValue(":today", $curentDate);
    $res->execute();
    $getData = $res->fetchAll();

    if (!empty($getData)) {
        return "<span class='alert alert-danger p-3 rounded w-100 d-block'>Error: Student attendance already taken!</span>";
    }



    // Insert attendance for each student
    $success = 0;
    $error = 0;

    foreach($attend as $attn_key => $attn_value) {

        $query = "INSERT INTO tbl_attendence(roll, attend, att_time) VALUES(:roll, :attend, :att_time)";
        $res = $this->db->pdo->prepare($query);
        $res->bindValue(":roll", $attn_key);
        $res->bindValue(":attend", $attn_value);
        $res->bindValue(":att_time", $curentDate);
        $result = $res->execute();

        if($result) {
            $success++;
        } else {
            $error++;
        }
    }

    // Show  message
    if($success > 0 && $error === 0) {
        return "<span class='alert alert-success p-3 rounded w-50 d-block'>Success: Students Attendence Successfully today!</span>";
    } else {
        return "<span class='alert alert-danger p-3 rounded w-50 d-block'>Error: Student Attendence not Saved,!</span>";
    }
}

public function getDateLists() {
    $query = "SELECT DISTINCT att_time FROM tbl_attendence";
    $res = $this->db->pdo->prepare($query);
    $res->execute();
    $getData = $res->fetchAll();

    if($getData) {
        return $getData;
    }
}

public function getStudentByDate($date) {
    $query = "SELECT tbl_student.name, tbl_attendence.*
    FROM tbl_student
    INNER JOIN tbl_attendence
    ON tbl_student.roll = tbl_attendence.roll
    WHERE att_time = '$date'";
    $data = $this->select($query);
   return $data;
}
public function updateAttendStudent($attend, $dt) {

    // Insert attendance for each student
    $success = 0;
    $error = 0;

    foreach($attend as $roll =>  $attn_value) {


        $query = "UPDATE tbl_attendence
          SET attend = :attend
          WHERE roll = :roll";
        $res = $this->db->pdo->prepare($query);
        $res->bindValue(":attend", $attn_value);
        $res->bindValue(":roll", $roll);
        $result = $res->execute();

        if($result) {
            $success++;
        } else {
            $error++;
        }
    }
    if($success > 0 && $error === 0) {
        return "<span class='alert alert-success p-3 rounded w-50 d-block'>Success: Attendance Updated Successfully!</span>";
    } else {
        return "<span class='alert alert-danger p-3 rounded w-50 d-block'>Error: Attendence Not Updated</span>";
    }
}
    // helpers functions

    private function select($query) {
        $res   = $this->db->pdo->prepare($query);
        $res->execute();
        $data = $res->fetchAll();
        if($data) {
            return $data;
        }
    }


}