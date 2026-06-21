<!DOCTYPE html>
<html>
<head>
    <title>Edit Faculty Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .form-container {
            width: 400px;
            margin: 50px auto;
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
    $fid = $_GET['id'];
}
include '../paritial/config.php';

$sql="SELECT f.fname, f.femail, c.deptno, c.deptname
        FROM faculty f 
        LEFT JOIN faculty_cabin c ON f.fid = c.fid 
        WHERE f.fid=$fid";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_assoc($result);

?>
<div class="form-container">
    <h2>Edit Faculty Profile</h2>
    <form action="" method="POST">
        <label for="faculty_name">Faculty Name</label>
        <input type="text" id="faculty_name" name="faculty_name" value="<?php echo $row['fname']; ?>" required>

        <label for="faculty_email">Email</label>
        <input type="email" id="faculty_email" name="faculty_email" value="<?php echo $row['femail']; ?>" required>

        <?php
        if(!empty($row['deptno'])){
            echo "<label for='dept_no'>Department Number</label>";
            echo "<input type='text' id='dept_no' name='dept_no' value='" . $row['deptno'] . "' required>";
            echo "<label for='dept_name'>Department Name</label>";
            echo "<input type='text' id='dept_name' name='dept_name' value='" . $row['deptname'] . "' required>";

        }
        

        ?>
        <button type="submit" class="btn" name="update">Update Profile</button>
        <button type="submit" class="btn" name="back">Back to Profile</button>
       
    </form>
</div>
 <?php
        if(isset($_POST['update'])){
            $faculty_name = $_POST['faculty_name'];
            $faculty_email = $_POST['faculty_email'];
            $dept_no = $_POST['dept_no'];
            $dept_name = $_POST['dept_name'];
            $update_sql = "UPDATE faculty f 
            LEFT JOIN faculty_cabin c ON f.fid = c.fid
         SET f.fname = '$faculty_name', f.femail = '$faculty_email', c.deptno = '$dept_no', c.deptname = '$dept_name'
         WHERE f.fid = $fid";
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
