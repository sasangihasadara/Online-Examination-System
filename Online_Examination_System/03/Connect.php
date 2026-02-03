<?php

$server = 'localhost';
$username = 'root';
$password='';
$dbname = 'exam_system_crud';

$con= mysqli_connect(@$server,$username,$password,$dbname);

if(!$con){
    die("Connection_Faild".mysqli_connect_error());
}

?>