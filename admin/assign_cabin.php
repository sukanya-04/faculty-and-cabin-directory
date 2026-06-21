<?php include '../paritial/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    .main-content {
        padding: 20px;
        background-color: #ecf0f1;
        width: 80%;
        
        transform: translateX(25%);
        min-height: 100vh;
     }
    h1 {
      text-align: center;
      color: #333;
      font-size:40px;
      margin-bottom: 20px;
      margin-top: 10px;
      padding:20px;
    }
    form{
        width:60%;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        margin: 0 auto;
    }
     label {
            display: block;
            margin-bottom: 8px;
            padding:15px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"] ,select{
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 15px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus select:focus {
            border-color: #007BFF;
            outline: none;
        }
     button {
            width: 100%;
            padding: 12px;
            background: #007BFF;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #0056b3;
        }
    @media (max-width: 1200px) {
        .main-content {
            width: 80%;
            transform: translateX(0);
        }
        .main-content{
          height: auto;
        }
    }
    </style>
</head>
<body>
    <?php include '../paritial/navbar_admin.php'; ?>
    
        <?php
        $faculty_id = $_GET['fid'] ?? null;
        $sql = "SELECT * FROM faculty WHERE fid =$faculty_id AND fid NOT IN (SELECT fid FROM faculty_cabin)";
       $res=mysqli_query($con,$sql);
        $faculty = mysqli_fetch_assoc($res);
        if (isset($_POST['assign'])) {
            $deptno   = $_POST['deptno'];
            $deptname = $_POST['deptname'];
            if(empty($deptno) || empty($deptname)){
                echo "<script>alert('Please select department number and name');</script>";
            }
            else{
            $sql = "INSERT INTO faculty_cabin (fid, deptno, deptname) VALUES ('$faculty_id', '$deptno', '$deptname')";
            if (mysqli_query($con, $sql)) {
                echo "<script>alert('Cabin assigned successfully');
                window.location.href='cabin_alloc.php';</script>";
            } else {
                echo "<script>alert('Error assigning cabin');</script>";
            }
            }
        }
    ?>
    <div class="main-content">
        <h1>Assign Cabin for Faculty</h1>
     <?php if (!empty($faculty)) { ?>
        

        <form method="POST">
            <label for="faculty">Faculty Name:</label>
            <input type="text" name="faculty_name" value="<?php echo $faculty['fname']; ?>" readonly>
            <label for="email">Faculty Email:</label>
            <input type="text" name="faculty_email" value="<?php echo $faculty['femail']; ?>" readonly>
            <input type="hidden" name="faculty_id" value="<?php echo $faculty_id; ?>">
            <label>Department Number:</label>
            <select name="deptno">
                <option value="">Select Department Number</option>
                <option value="101">101</option>
                <option value="102">102</option>
                <option value="103">103</option>
                <option value="104">104</option>
                <option value="105">105</option>
            </select>
            <label>Department Name:</label>
            <select name="deptname">
                <option value="">Select Department</option>
                <option value="computer science">Computer Science</option>
                <option value="electronics">Electronics</option>
                <option value="kannad">Kannada</option>
                <option value="english">English</option>
                <option value="Mathsmatics">Mathsmatics</option>
            </select>
            <button type="submit" name="assign">Assign Cabin</button>
        </form>
    <?php } else { ?>
        <p>Invalid faculty selection.</p>
    <?php } ?>
</body>
</html>