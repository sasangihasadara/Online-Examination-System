<?php 
include'Connect.php';
// Checking if the form has been submitted by checking if the 'submit' button is set
if(isset($_POST['submit'])){
    // Retrieving the form data from POST request
    $title=$_POST['title'];
    $content = $_POST['content'];

// SQL query to insert the new notice into the 'notice' table
    $sql ="insert into `notice`(title,content)values('$title','$content')";

    // Executing the SQL query
    $result= mysqli_query($con,$sql);

// Checking if the query was successful
    if($result){
        header('location:notice_dashboard.php');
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
                    Notice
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
                <input type="text" id="topic" name="title" placeholder="Notice Topic">
            </div>

            <!-- <div class="form-group">
                <label for="priority">Priority</label>
                <select id="priority" name="priority">
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                </select>
            </div>

            <div class="form-group">
                <label for="type" >Type</label>
                <select id="type"name="type">
                    <option value="technical">Technical</option>
                    <option value="administrative">Administrative</option>
                    <option value="other">Other</option>
                </select>
            </div> -->

            <textarea placeholder="Enter your notice here..." name="content"></textarea>
            <button class="send-button" name="submit">Send</button>
        </form>
    </section>

    <section class="notice-section">
            <h2>Notice Preview</h2>
            <br>
            <ul>
            <?php
            // SQL query to select all notices from the 'notice' table
                $sql ="select * from `notice`";
                $result = mysqli_query($con,$sql);
                // Checking if the query returned any results
                if($result){
                    // Looping through each row (notice) and displaying it
                    while($row=mysqli_fetch_assoc($result)){
                        $id=$row['id'];// Storing the notice ID
                        $title=$row['title'];// Storing the notice title
                        $content=$row['content']; // Storing the notice content
                        // Displaying the notice in an unordered list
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