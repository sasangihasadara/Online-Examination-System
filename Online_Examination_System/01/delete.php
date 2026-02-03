
<?php
// Including the file that contains the database connection
include 'connect.php';

// Checking if 'deleteid' is set in the URL (GET request)
if(isset($_GET['deleteid'])){
     // Retrieving the 'deleteid' from the URL and storing it in the variable $id
    $id=$_GET['deleteid'];

    // SQL query to delete the record from the 'notice' table where the 'id' matches the given $id
    $sql="delete from `notice` where id='$id'";

// Executing the SQL query using mysqli_query function
    $result=mysqli_query($con,$sql);

    // Checking if the query was successful
    if($result){
        // echo"Deleted";
        header('location:notice_dashboard.php');
    }else{
        die(mysqli_error($con));
    }

}
?>