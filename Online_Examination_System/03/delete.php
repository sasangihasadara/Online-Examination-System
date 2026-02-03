<?php
include 'connect.php';
if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];

    $sql="delete from `exam` where id='$id'";

    $result=mysqli_query($con,$sql);
    if($result){
        // echo"Deleted";
        header('location:Exam_dashboard.php');
    }else{
        die(mysqli_error($con));
    }

}
?>