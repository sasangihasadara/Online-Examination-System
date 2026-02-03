<?php
include 'connect.php';
$id=$_GET['updateid'];
$sql="Select * from `exam` where id =$id";

$result=mysqli_query($con,$sql);
$row=mysqli_fetch_assoc($result);
$title=$row['title'];
$subject=$row['subject'];
$content=$row['content'];

if(isset($_POST['submit'])){
$title=$_POST['title'];
// $date=$_POST['date'];
$subject=$_POST['subject'];
$content=$_POST['content'];

$sql ="update `exam` set id=$id,title='$title',subject='$subject',content='$content' where id=$id";

$result=mysqli_query($con,$sql);

if($result){
    // echo"Data Inserted";
    header('location:Exam_dashboard.php');
}
else{
    die(mysqli_error($con));
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutor-Admin_Dashboard</title>
    <link rel="stylesheet" href="Exam_dashboard.css">
    <script src="Exam_dashboard.js"></script>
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
                <button class="side_bar_btn ">
                    Lecturers
                </button>
            </div>

            <div class="side_bar_element" >
                <button class="side_bar_btn hold active">
                    <a href="Exam_dashboard.php">Exam</a> 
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
        <form action="" method="post">

        <div class="form-group">
            <label for="topic">Enter Topic</label>
            <input type="text" id="topic" name="title" value="<?php echo "$title"?>" placeholder="Notice Topic">
        </div>
        <!-- <div class="form-group">
            <label for="topic">Date</label>
            <input type="date" id="topic" name="date">
        </div> -->

        <div class="form-group">
            <label for="subject">Subject</label>
            <select id="subject"name="subject" >
                <option value="ph_ad" name="subject">Photoshop Advanced</option>
                <option value="ill" name="subject">Illustrator</option>
                <option value="cphy" name="subject">Color phychology</option>
            </select>
        </div>

        <textarea placeholder="Enter your notice here..." value="<?php echo "$content"?>" name="content"></textarea>
        <button class="send-button" name="submit">Post</button>
        </form>
    </div>

        <section class="exam-section">
            <h2>Exams</h2>
            <ul>
                <li>
                    <?php 
                    $sql ="select * from `exam`";
                    $result=mysqli_query($con,$sql);
                    if($result){
                        while($row=mysqli_fetch_assoc($result)){
                            $id=$row['id'];
                            $title =$row['title'];
                            $subject=$row['subject'];
                            $content=$row['content'];
                            echo'<h3>'.$title.' | '.$subject.'</h3>
                    <p>'.$content.'</p>
                    <button class="enroll-btn"><a href="delete.php?deleteid='.$id.'">Delete</a></button>
                    <button class="enroll-btn"><a href="update.php?updateid='.$id.'">Update</a></button>';
                        }
                    }?>
                    <h3>Photoshop Advanced</h3>
                    <p>The exam held on a 23 Aug from 18:00 to 20:00.</p>
                    <button class="enroll-btn"><a href="">Delete</a></button>
                    <button class="enroll-btn"><a href="">Update</a></button>
                    <div class="expand-collapse">
                        <i class="fa fa-chevron-down"></i>
                    </div>
                </li>
            </ul>
        </section>
        
 
</body>
</html>