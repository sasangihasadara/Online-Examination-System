<?php
include 'connect.php'; 
$id=$_GET['updateid'];
$sql="Select * from `tutor` where id=$id";

$result=mysqli_query($con,$sql);
$row=mysqli_fetch_assoc($result);
$fname=$row['fast_name'];
$lname=$row['last_name'];
$email=$row['email'];
$nic=$row['nic'];
$password=$row['password'];
$conpassword=$row['confirm_password'];
$mobile=$row['mobile'];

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
        // echo"Inserted";
        header('location.Tutor_dashboard.php');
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
                    <input type="text" id="first-name" name="first-name" value="<?php echo $fname?>" required>
                </div>
                <div class="input-group">
                    <label for="last-name">Last Name:</label>
                    <input type="text" id="last-name" name="last-name" value="<?php echo $lname?>" required>
                </div>
                <div class="input-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo $email?>" required>
                </div>
                <div class="input-group">
                    <label for="nic-number">NIC Number:</label>
                    <input type="text" id="nic-number" name="nic-number" value="<?php echo $nic?>" required>
                </div>
                <div class="input-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" value="<?php echo $password?>" required>
                </div>
                <div class="input-group">
                    <label for="confirm-password">Confirm Password:</label>
                    <input type="password" id="confirm-password" name="confirm-password" value="<?php echo $conpassword?>" required>
                </div>
                <div class="input-group">
                    <label for="contact-number">Contact Number:</label>
                    <input type="tel" id="contact-number" name="contact-number" value="<?php echo $mobile?>" required>
                </div>
    
                <button type="submit" name="submit">Update</button>
            </form>
        </section>
    </main>

    <footer>
        <p>Copyright © 2024 Website. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>