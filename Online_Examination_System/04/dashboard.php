<?php 
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student-Admin-Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <script src="dashboard.js"></script>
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
                <button class="side_bar_btn hold">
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
                <button class="side_bar_btn hold active">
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
    <section class="exam-section">
            <h2>Inquiries Box</h2>
            <br>
            <ul>
            <?php
                $sql ="select * from `inquire`";
                $result = mysqli_query($con,$sql);
                if($result){
                    while($row=mysqli_fetch_assoc($result)){
                        $id=$row['id'];
                        $examid=$row['exam_id'];
                        $priority=$row['priority'];
                        $type=$row['type'];
                        $content=$row['content'];
                        echo'<li>
                        <h3> '.$examid.' | '.$priority.' | '.$type.'</h3>
                        <p> '.$content.'</p>
                        <button class="enroll-btn"><a href="delete.php?deleteid='.$id.'">Delete</a></button>
                        </li>';
                    }
                }

            ?>
            </ul>
    </section>
 
</body>
</html>