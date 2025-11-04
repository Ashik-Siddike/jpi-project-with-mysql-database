<?php

class Student{

private $db_connection;

public function __construct(){

$host_name='localhost';
$user_name='root';
$password='';
$db_name='db_student_info';

$this->db_connection=mysqli_connect($host_name,$user_name,$password,$db_name);

if(!$this->db_connection){
    die('Connection problem: ' . mysqli_connect_error());
}
}

public function save_student_info($data){

$roll  = mysqli_real_escape_string($this->db_connection, isset($data['roll']) ? $data['roll'] : '');
$name  = mysqli_real_escape_string($this->db_connection, isset($data['name']) ? $data['name'] : '');
$phone = mysqli_real_escape_string($this->db_connection, isset($data['phone_number']) ? $data['phone_number'] : '');
$blood = mysqli_real_escape_string($this->db_connection, isset($data['blood_group']) ? $data['blood_group'] : '');

$sql = "INSERT INTO student (id_no, student_name, phone_number, blood_group) VALUES ('$roll', '$name', '$phone', '$blood')";

if(mysqli_query($this->db_connection,$sql)){
$message='save successfully';
return $message;

} else {
    die('Query problem: ' . mysqli_error($this->db_connection));
}
}


public function select_all_student(){
    $sql="SELECT * FROM student";
    $query_result = mysqli_query($this->db_connection, $sql);
    if($query_result){
        return $query_result;
    } else {
        die('Query problem: ' . mysqli_error($this->db_connection));
    }
}

}



?>
