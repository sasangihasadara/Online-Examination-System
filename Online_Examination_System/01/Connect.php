
<?php

$server = 'localhost';
$username = 'root';
$password='';
$dbname = 'exam_system_crud';

// Establishing connection to the database
$con=mysqli_connect(@$server,$username,$password,$dbname);

// Checking if the connection was successful
if(!$con){
    // If the connection fails, output the error message and stop further execution
    die("Connection_Faild".mysqli_connect_error());
}

?>