<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="paritial/style.css">
    
</head>
<body>
    <div class="login-card">
        <form action="" method="POST">
    <h2>Multi-User Login</h2>
    
    <select name="role" required>
        <option value="student">Student</option>
        <option value="faculty">Faculty</option>
        <option value="admin">Admin</option>
    </select>

    <input type="text" name="username" placeholder="Username" required >
    <input type="password" name="password" placeholder="Password" required>
    
    <button type="submit" name="login">Login</button>
    
    
        <div class="footer-links">
            <p>Don't have an account? 
             <a href="student/register_student.php" >Register Student</a> | 
            <a href="faculty/register_faculty.php">Register Faculty</a>
            </p>
        </div>
       

    </form>
 </div>
    

<?php
include 'paritial/config.php';

if(isset($_POST['login'])) {
    $role = $_POST['role'];
    $user = $_POST['username'];
    $pass = $_POST['password'];

   

    // Determine the table based on role
    
    if($role == "student") { 
        $sql= "select * from student where stud_name='$user'";
        $res=mysqli_query($con,$sql);


    if(mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        
        if(password_verify($pass, $row['stud_pass'])) {
            session_start();
            $_SESSION['studname'] = $row['stud_name'];
            $_SESSION['stud_id'] = $row['stud_id'];
            $_SESSION['role'] = $role;
            header("Location: student/welcome.php");
        } else {
            echo "<script>alert('Invalid password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }
}
elseif($role == "faculty") { 
    
        $sql= "select * from faculty where fname='$user'";
        $res=mysqli_query($con,$sql);


    if(mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        
        if(password_verify($pass, $row['fpass'])) {
            session_start();
            $_SESSION['faculty_name'] = $row['fname'];
            $_SESSION['faculty_id'] = $row['fid'];
            $_SESSION['role'] = $role;
            header("Location: faculty/faculty_dashboard.php");
        } else {
            echo "<script>alert('Invalid password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }
}
elseif($role == "admin") { 
        $sql= "select * from admin where aname='$user'";
        $res=mysqli_query($con,$sql);
    if(mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        if($pass==$row['apassword']) {
            session_start();
            $_SESSION['admin_name'] = $row['aname'];
            
            header("Location: admin/dashboard.php");
        } else {
            echo "<script>alert('Invalid password');</script>";
        }
 }
 else {
        echo "<script>alert('User not found');</script>";
    }
     }
}


?>
</body>
</html>