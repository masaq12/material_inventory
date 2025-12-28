<?php

class Question {
// Database information
private $host     = 'localhost';
private $username = 'root';
private $password = 'DSP@78545487';
private $database = 'pakainfo_v1';
public  $db;

public function __construct(){
if(!isset($this->db)){
	// simple Connect to the database    
	try {
	$this->db = new mysqli($this->host, $this->username, $this->password, $this->database);
	}catch (Exception $e){
	$error = $e->getMessage();
	echo $error;
	}
}
}
public function get_questions(){
 $select = "SELECT * FROM `questions` where is_enabled = '1' ";
 $row_data = mysqli_query($this->db ,$select);
 return mysqli_fetch_all($row_data);
}
public function question_options($ques_id) {
 $select = "SELECT * FROM `question_options` where ques_id = '$ques_id' AND is_enabled = '1'  ";
 $row_data = mysqli_query($this->db ,$select);
 return mysqli_fetch_all($row_data);
} 
public function solution($ques_id) {
 $select = "SELECT * FROM `question_solution` where ques_id = '$ques_id' ";
 $row_data = mysqli_query($this->db ,$select);
 return mysqli_fetch_all($row_data);
} 
}
?>