<?php 
include '../paritial/config.php';
session_start();
if(isset($_POST['register'])){
    $facultyname=$_POST['facultyname'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $confirm_password=$_POST['confirm_password'];
    if($password != $confirm_password){
        echo "<script>alert('Passwords do not match');</script>";
        echo "<script>window.location.href='register_faculty.php';</script>";
    }
   
        $sql="SELECT * FROM faculty WHERE fname='$facultyname' and femail='$email'";
        $result=mysqli_query($con,$sql);
        $row=mysqli_num_rows($result);
        if($row>0){
            echo "<script>alert('Username already exists');</script>";
            
        }
        else{
            $hash=password_hash($password,PASSWORD_DEFAULT);
            $query="INSERT INTO `faculty`(`fname`, `femail`, `fpass`) VALUES ('$facultyname','$email','$hash')";
            $res=mysqli_query($con,$query);
            if($res){
                echo "<script>alert('Registration successful');</script>";
                header('Location: ../login.php');
            }
            else{
                echo "<script>alert('Registration failed');</script>";
            }
        }
        
        
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
    <link rel="stylesheet" href="../paritial/style.css">
</head>
<body>
    <div class="reg_container">
        <div class="form-box">
            <h1>Faculty</h1>
            <h1>Register</h1>
            <form action="" method="post">
                <input type="text" name="facultyname" placeholder="Username" required><br><br>
                <input type="email" name="email" placeholder="Email" required><br><br>
                <input type="password" name="password" placeholder="Password" required><br><br>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required><br><br>
               
                <button type="submit" name="register">Register</button>
                <p>Already have an account?<a href="../login.php">Login</a></p>
            </form>
        </div>
       
    </div>
</body>
</html>