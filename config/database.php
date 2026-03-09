<?php 
$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";    
$conn = mysqli_connect($localhost, $username, $password, $dbname);  
if($conn === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}   
?>