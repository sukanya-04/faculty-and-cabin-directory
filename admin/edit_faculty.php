<?php
include '../paritial/config.php';


?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Faculty</title>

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
            width: 40%;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            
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
        input[type="text"], input[type="email"],select {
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
            margin-top:12px;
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
    <h2>Update Faculty Details</h2>
    <form method="post">

    <?php
    $id = $_GET['fid'];
    $sql = "SELECT * FROM faculty WHERE fid=$id";
    $res = mysqli_query($con, $sql); 
    $row=mysqli_fetch_assoc($res);
    ?>
        <label>Name:</label><br>
        
        <input type="text" name="name" value="<?php echo $row['fname']; ?>" readonly><br><br>
        <?php
        $sql = "SELECT * FROM faculty_cabin WHERE fid=$id";
        $res = mysqli_query($con, $sql);
        $row=mysqli_fetch_assoc($res);
        ?>

        <label>Department Number:</label><br>
        <select name="deptno" required>
            <option value="<?php echo $row['deptno']; ?>"><?php echo $row['deptno']; ?></option>
            <option value="101" <?php if($row['deptno'] == '101') echo 'selected'; ?>>101</option>
            <option value="102" <?php if($row['deptno'] == '102') echo 'selected'; ?>>102</option>
            <option value="103" <?php if($row['deptno'] == '103') echo 'selected'; ?>>103</option>
            <option value="104" <?php if($row['deptno'] == '104') echo 'selected'; ?>>104</option>
            <option value="105" <?php if($row['deptno'] == '105') echo 'selected'; ?>>105</option>
        </select><br><br>

        <label>Department Name:</label><br>
        <select name="deptname" required>
            <option value="<?php echo $row['deptname']; ?>"><?php echo $row['deptname']; ?></option>
            <option value="Computer Science" <?php if($row['deptname'] == 'Computer Science') echo 'selected'; ?>>Computer Science</option>
            <option value="Electronics" <?php if($row['deptname'] == 'Electronics') echo 'selected'; ?>>Electronics</option>
            <option value="english" <?php if($row['deptname'] == 'english') echo 'selected'; ?>>English</option>
            <option value="kannada" <?php if($row['deptname'] == 'kannada') echo 'selected'; ?>>Kannada</option>
            <option value="Mathsmatics" <?php if($row['deptname'] == 'Mathsmatics') echo 'selected'; ?>>Mathsmatics</option>
        </select><br><br>

        <label>Status:</label><br>
        <select name="status" required>
            <option value="in-cabin" <?php if($row['status'] == 'in-cabin') echo 'selected'; ?>>in-cabin</option>
            <option value="out-of-cabin" <?php if($row['status'] == 'out-of-cabin') echo 'selected'; ?>>out-of-cabin</option>
            <option value="in-class" <?php if($row['status'] == 'in-class') echo 'selected'; ?>>in-class</option>
            <option value="absent" <?php if($row['status'] == 'absent') echo 'selected'; ?>>absent</option>
        </select><br><br>
        <input type="submit" name="update" class="btn btn-update" value="Update">
        
    <?php


if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $department = $_POST['deptname'];
    $deptno = $_POST['deptno'];
    $status = $_POST['status'];
    if(empty($name) || empty($department) || empty($deptno) || empty($status)){
        echo "<script>alert('Please fill all fields');</script>";
    }
    else{
        // Update faculty table
    $sql1 = "UPDATE faculty SET fname='$name'  
            WHERE fid=$id";
        mysqli_query($con, $sql1);

        // Update cabin table
        $sql2 = "UPDATE faculty_cabin 
            SET deptno='$deptno',deptname='$department',status='$status' 
            WHERE fid=$id";
        mysqli_query($con, $sql2);

   

        echo "<script>alert('Record updated successfully'); window.location='faculty_management.php';</script>";
}
}
?>
    </form>
    </div>
</body>
</html>
