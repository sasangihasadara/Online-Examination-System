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

    $sql ="insert into `tutor`(fast_name,last_name,email,nic,password,confirm_password,mobile)values('$fname','$lname','$email','$nic','$password','$conpassword','$mobile')";

    $result=mysqli_query($con,$sql);

    if($result){
        echo"Data Inserted";
        // header('location.Tutor profile.php');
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
            <h2>Sign Up(Tutor)</h2>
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
    
                <button type="submit" name="submit">Sign Up</button>
                <div class="signin">If you have Account<a href="sign in.php"> Sign In</a></div>
            </form>
        </section>
    </main>

    <footer>
        <p>Copyright © 2024 Website. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>