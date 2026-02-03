<?php 
include'connect.php';

$id=$_GET['updateid'];
$sql ="Select * from `inquire` where id =$id";

$result = mysqli_query($con,$sql);

$row=mysqli_fetch_array($result);
$id=$row['id'];
$examid=$row['exam_id'];
$priority=$row['priority'];
$type=$row['type'];
$content=$row['content'];

if(isset($_POST['submit'])){
    $examId=$_POST['exam-id'];
    $priority = $_POST['priority'];
    $type=$_POST['type'];
    $content = $_POST['content'];

    $sql ="Update `inquire` set id =$id,exam_id='$examid',priority='$priority',type='$type',content='$content' where id = $id";    
    $result= mysqli_query($con,$sql);

    if($result){
        // echo"Your Inquirie message updated!";
        header('location:inquiries.php');
    }else{
        die(mysqli_error($con));
    }

}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Examination System</title>
    <link rel="stylesheet" href="Inquiries.css">
</head>
<body>
    <header>
        <h1>Online Examination System</h1>
        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Search</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="user-info">
            <h2>EP21321212 Karen William</h2>
            <p>200522702422, 654 Britch Street</p>

            <button class="tab-button">Exams</button>
            <button class="tab-button">Notice Board</button>
            <button class="tab-button">My Exams</button>
            <button class="tab-button active">Inquiries</button>
        </section>

        </section>
        <section class="inquiry-section">

            <center><h1>Inquiries</h1></center>

            <form action="" method="post">

                <div class="form-group">
                    <label for="exam-id">Enter Your</label>
                    <input type="text" id="exam-id" name="exam-id" placeholder="Exam ID">
                </div>

                <div class="form-group">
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
                </div>

                <textarea placeholder="Enter your inquiry here..." name="content"></textarea>
                <button class="send-button" name="submit">Send</button>
            </form>
        </section>
    </main>

    <footer>
        <p>Copyright © 2024 Website. All rights reserved.</p>
    </footer>

    <script src="home.js"></script>
</body>
</html>