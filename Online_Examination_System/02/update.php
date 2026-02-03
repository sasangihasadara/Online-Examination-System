<?php
include 'connect.php'; 
$id= $_GET['updateid'];
$sql = "Select * from `student` where id=$id";

if(isset($_POST['submit'])){
    $fname=$_POST['first-name'];
    $lname=$_POST['last-name'];
    $email=$_POST['email'];
    $nic=$_POST['nic-number'];
    $password=$_POST['password'];
    $conpassword=$_POST['confirm-password'];
    $mobile=$_POST['contact-number'];
    $edstate=$_POST['education-state'];

    $sql ="update `student` set id = $id,fast_name='$fname',last_name='$lname',email='$email',nic='$nic',password='$password',confirm_password='$conpassword',mobile='$mobile',education_state='$edstate' where id=$id";

    $result=mysqli_query($con,$sql);

    if($result){
        // echo"Inserted";
        header('location.Student_dashboard.php');
    }
    else
    {
        die(mysqli_error($con));
    }

}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Examination System</title>
    <link rel="stylesheet" href="Sign Up.css">
</head>
<body>
    <header>
        <h1>Online Examination System</h1>
    </header>

    <main>
        <section class="signup-form">
            <h2>Sign Up</h2>
            <form method="post" id="signup-form">
                <div class="input-group">
                    <label for="first-name">First Name:</label>
                    <input type="text" id="first-name" name="first-name" required>
                </div>
                <div class="input-group">
                    <label for="last-name">Last Name:</label>
                    <input type="text" id="last-name" name="last-name" required>
                </div>
                <div class="input-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="nic-number">NIC Number:</label>
                    <input type="text" id="nic-number" name="nic-number" required>
                </div>
                <div class="input-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="input-group">
                    <label for="confirm-password">Confirm Password:</label>
                    <input type="password" id="confirm-password" name="confirm-password" required>
                </div>
                <div class="input-group">
                    <label for="contact-number">Contact Number:</label>
                    <input type="tel" id="contact-number" name="contact-number" required>
                </div>
                <div class="input-group">
                    <label for="education-state">Education State:</label>
                    <select id="education-state" name="education-state" required>
                        <option value="" >Select</option>
                        <option value="" name="education-state">O/L</option>
                        <option value="" name="education-state">A/L</option>
                        <option value="" name="education-state">Undergraduate</option>
                        </select>
                </div>
                <button type="submit" name="submit">Sign Up</button>
            </form>
        </section>
    </main>

    <footer>
        <p>Copyright © 2024 Website. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>