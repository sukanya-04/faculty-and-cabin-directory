<?php
include '../paritial/config.php';


?>

<!DOCTYPE html>
<html>
<head>
    <title>Update student</title>

    <title>Update Faculty & Cabin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
            min-height:100vh;
        }
        .container {
            width:35%;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            height: 500px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #555;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn-update {
            background-color: #4CAF50;
            margin-top: 12px;
            color: white;
        }
        .btn-update:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
   <?php include '../paritial/navbar_admin.php'; ?>
    <div class="container">
    <h2>Update student Details</h2>
    <form method="post">

    <?php
    $id = $_GET['sid'];
    $sql = "SELECT * FROM student WHERE stud_id=$id";
    $res = mysqli_query($con, $sql); 
    $row=mysqli_fetch_assoc($res);
    ?>
        <label>Name:</label><br>
        
        <input type="text" name="name" value="<?php echo $row['stud_name']; ?>" required><br><br>
       

        <label>Email:</label><br>
        <input type="email" name="stud_email" value="<?php echo $row['stud_email']; ?>" required><br><br>

        <label>Course:</label><br>
        <input type="text" name="course" value="<?php echo $row['stud_course']; ?>   " required><br><br>

        <input type="submit" name="update" class="btn btn-update" value="Update">
        
        </form>
    </div>
    <?php


if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $course = $_POST['course'];
    $email = $_POST['stud_email'];
   

    $sql1 = "UPDATE student SET stud_name='$name' , stud_email='$email', stud_course='$course' 
            WHERE stud_id=$id";
        mysqli_query($con, $sql1);

        
   

        echo "<script>alert('Record updated successfully'); window.location='student_management.php';</script>";
}
?>
    </form>
    </div>
</body>
</html>
