<?php
include 'connect.php'; 

if(isset($_POST['submit'])){
    $fname=$_POST['first-name'];
    $lname=$_POST['last-name'];
    $email=$_POST['email'];
    $nic=$_POST['nic-number'];
    $password=$_POST['password'];
    $conpassword=$_POST['confirm-password'];
    $mobile=$_POST['contact-number'];
    $edstate=$_POST['education-state'];

    $sql ="insert into `student`(fast_name,last_name,email,nic,password,confirm_password,mobile,education_state)values('$fname','$lname','$email','$nic','$password','$conpassword','$mobile','$edstate')";

    $result=mysqli_query($con,$sql);

    if($result){
        // echo"Inserted";
        header('location.Studentprofile.php');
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
            <h2>Sign Up(Student)</h2>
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
                    <input type="password" id="pass" name="password" required>
                </div>
                <div class="input-group">
                    <label for="confirm-password">Confirm Password:</label>
                    <input type="password" id="confirm-password" name="confirm-password" required>
                </div>
                <div id="msg">
            <p class="prevent" id="upper"> Should be at least one uppercase letter</p>
            <p class="prevent" id="lower"> Should be at least one lowercase letter</p>
            <p class="prevent" id="num"> Should be at least one number </p>
            <p class="prevent" id="spec"> Should be at least one special character </p>
            <p class="prevent" id="len"> Should be at least 8 characters </p>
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

    <script src="Sign up.js"></script>
</body>
</html>