<?php
include 'connect.php';
if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];

    $sql="delete from `tutor` where id='$id'";

    $result=mysqli_query($con,$sql);
    if($result){
        // echo"Deleted";
        header('location:Tutor_dashboard.php');
    }else{
        die(mysqli_error($con));
    }

}
?>