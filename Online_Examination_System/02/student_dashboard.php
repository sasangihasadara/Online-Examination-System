<?php
include 'connect.php'

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student-Admin-Dashboard</title>
    <link rel="stylesheet" href="student_dashboard.css">
    <script src="student_dashboard.js"></script>
</head>
<body>
    <!----------------------- Nevigation Bar ---------------------------------------->
    <nav>
        <h3 class="main_text">Online Examination System</h3>
        <a href="/index.html">Sign Out</a>
    </nav>
    <!--------------------------- Slide Bar --------------------------------------->
    <div class="side_bar_area">
        <div class="side_bar">
            <div class="side_bar_element" >
                <button class="side_bar_btn hold active">
                    Students
                </button>
            </div>

            <div class="side_bar_element">
                <button class="side_bar_btn">
                    Lecturers
                </button>
            </div>

            <div class="side_bar_element" >
                <button class="side_bar_btn hold">
                    Exam
                </button>
            </div>

            <div class="side_bar_element" >
                <button class="side_bar_btn hold ">
                    Inquiries
                </button>
            </div>

            <div class="side_bar_element" >
                <button class="side_bar_btn hold">
                    Notice
                </button>
            </div>

            
            <p class="cright">Copyright &#169; 2024 SLIIT_MLB  </p>
        </div>
    </div>
    <!------------------------------------- Main Work Area ------------------------------>
    
    <div class="content">
    <h2>Student Details</h2>
    <table border = 2>
        <tr>
            <th>stid</th>
            <th>f_name</th>
            <th>l_name</th>
            <th>NIC</th>
            <th>Mobile</th>
            <th>Email</th>
            <th>Oparations</th>

        </tr>
        <tr>
            <?php
            $sql="select*from `student`";
            $result=mysqli_query($con,$sql);
            if($result){
                while($row=mysqli_fetch_assoc($result)){
                    $id=$row['stid'];
                    $fname =$row['fast_name'];
                    $lname =$row['last_name'];
                    $nic=$row['nic'];
                    $mobile=$row['mobile'];
                    $email=$row['email'];
                    echo'
                    <tr>
                    <td>'.$id.'</td>
                    <td>'.$fname.'</td>
                    <td>'.$lname.'</td>
                    <td>'.$nic.'</td>
                    <td>'.$mobile.'</td>
                    <td>'.$email.'</td>
                    <td>
                        <button><a href="update.php?updateid='.$id.'">Update</a></button>
                        <button><a href="delete.php?deleteid='.$id.'">Delete</a></button>
                    </td>
                    </tr>';
                    
                }
            }
            ?>

            </tr>

        </table>
    
    </div>
    <button class="add"><a href="Sign Up.php">Add User</a></button>

 
</body>
</html>