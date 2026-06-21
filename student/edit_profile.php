<!DOCTYPE html>
<html>
<head>
    <title>Edit Student Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .form-container {
            width: 400px;
            margin: 90px auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn:hover {
            background: #0056b3;
        }

</style>
</head>
<body>
    
<?php
if(isset($_GET['id'])){
    $sid = $_GET['id'];
}
include '../paritial/config.php';

$sql=$sql="select * from student where stud_id='$sid'";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_assoc($result);


?>

<div class="form-container">
    <h2>Edit Student Profile</h2>
    <form action="" method="POST">
        <label for="student_name">Student Name</label>
        <input type="text" id="student_name" name="student_name" value="<?php echo $row['stud_name']; ?>" required>

        <label for="student_email">Email</label>
        <input type="email" id="student_email" name="student_email" value="<?php echo $row['stud_email']; ?>" required>

        <label for="course">Course</label>
        <input type="text" id="course" name="course" value="<?php echo $row['stud_course']; ?>" required>

        <button type="submit" class="btn" name="update">Update Profile</button>
        <button type="submit" class="btn" name="back">Back to Profile</button>
    </form>
    
</div>

 <?php
        if(isset($_POST['update'])){
            $student_name = $_POST['student_name'];
            $student_email = $_POST['student_email'];
            $course = $_POST['course'];
            $update_sql = "UPDATE student SET stud_name = '$student_name', stud_email = '$student_email', stud_course = '$course' WHERE stud_id = $sid";
            if(mysqli_query($con, $update_sql)){
                echo "<script>alert('Profile updated successfully!'); window.location.href='profile.php';</script>";
            } else {
                echo "<script>alert('Error updating profile: " . mysqli_error($con) . "');</script>";
            }
        }

        if(isset($_POST['back'])){
            echo "<script>window.location.href='profile.php';</script>";
        }
        ?>
</body>
</html>
