<?php 
include'connect.php';
$id=$_GET['updateid'];
$sql= "Select * from `notice` where id=$id";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_assoc($result);
$title=$row['title'];
$content = $row['content'];

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql ="Update `notice` set id=$id,title='$title',content='$content' where id=$id";

    $result= mysqli_query($con,$sql);

    if($result){
        header('location.notice_dashboard.php');
    }else{
        die(mysqli_error($con));
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student-Admin-Dashboard</title>
    <link rel="stylesheet" href="notice_dashboard.css">
    <script src="notice_dashboard.js"></script>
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
                <button class="side_bar_btn hold ">
                    Inquiries
                </button>
                
            </div>

            <div class="side_bar_element" >
                <button class="side_bar_btn hold active">
                    <a href="notice_dashboard.php">
                    Notice
                    </a>
                    
                </button>
                
            </div>

            
            <p class="cright">Copyright &#169; 2024 SLIIT_MLB  </p>
        </div>
    </div>
    <!------------------------------------- Main Work Area ------------------------------>
    <section class="inquiry-section">

        <center><h1>Notice</h1></center>

        <form action="" method="post">

            <div class="form-group">
                <label for="topic">Enter Topic</label>
                <input type="text" id="topic" name="title" value="<?php echo $title?>" placeholder="Notice Topic">
            </div>

            <textarea type="text" value="<?php echo $content?>" placeholder="Enter your notice here..."></textarea>
            <button class="send-button" name="submit">Send</button>
        </form>
    </section>

    <section class="notice-section">
            <h2>Inquiries Box</h2>
            <br>
            <ul>
            <?php
                $sql ="select * from `notice`";
                $result = mysqli_query($con,$sql);
                if($result){
                    while($row=mysqli_fetch_assoc($result)){
                        $id=$row['id'];
                        $title=$row['title'];
                        $content=$row['content'];
                        echo'<li>
                        <h3>'.$title.'</h3>
                        <p> '.$content.'</p>
                        <button class="enroll-btn"><a href="delete.php?deleteid='.$id.'">Delete</a></button>
                        <button class="enroll-btn"><a href="update.php?updateid='.$id.'">Update</a></button>
                        </li>';
                    }
                }

            ?>
            </ul>
    </section>
 
</body>
</html>