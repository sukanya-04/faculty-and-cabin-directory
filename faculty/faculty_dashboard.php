<?php
    include '../paritial/config.php';
    session_start();
    if(!isset($_SESSION['faculty_name'])){
        header('Location:../login.php');
    }
    else{
        $faculty_name=$_SESSION['faculty_name'];
        $faculty_id=$_SESSION['faculty_id'];
    }
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome</title>
   
    <style>
        
 /* Main Content */
   .main-content {
      padding: 20px;
      background-color: #ecf0f1;
      width: 80%;
      transform: translateX(25%);
      min-height: 100vh;
    }
    .main-content h1{
        color: #2c3e50;
        font-size: 2.5em;
        margin:20px 20px 20px 30px;
        text-align:center;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }
    .main-content p{
        color: #7f8c8d;
        font-size: 1.2em;
        margin: 20px 20px 20px 30px;
        text-align: center;
    }
   form {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    width: 400px;
    margin: 20px auto;
    font-family: Arial, sans-serif;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 6px;
    color: #333;
}

input[type="text"],
select,
textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.3s;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #007bff;
    outline: none;
}

textarea {
    resize: vertical; /* allow vertical resizing only */
    min-height: 80px;
}

input[type="submit"]{
    background: #007bff;
    color: #fff;
    padding: 10px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
}

input[type="submit"]:hover {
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
    @media (max-width: 450px) {
    .card{
          min-width:250px;
        }
    }
    </style>
</head>
<body>
    <?php include '../paritial/navbar_faculty.php';?>

  <div class="main-content">

   <?php




// Check cabin allocation
$sql = "SELECT f.fname, f.femail, c.deptno, c.deptname, c.status, c.description 
        FROM faculty f 
        LEFT JOIN faculty_cabin c ON f.fid = c.fid 
        WHERE f.fid=$faculty_id";
$res=mysqli_query($con,$sql);
$row=mysqli_fetch_assoc($res);
if(!$row['deptno']){
    // Cabin not allocated
    echo "<h1>Welcome, $faculty_name!</h1>";
    echo "<p>You have not been allocated a cabin yet. Please wait for the administration to assign you one.</p>"; 

}
else{
    // Cabin allocated
    echo "<h1>Welcome, $faculty_name!</h1>";
    echo "<p>Your cabin has been allocated.</p>";
    echo "<form action='' method='post'>";
    echo "<label>Department Number:</label><br>"; 
    echo "<input type='text' name='deptno' value='" . $row['deptno'] . "' readonly><br><br>";
    echo "<label>Department Name:</label><br>";
    echo "<input type='text' name='deptname' value='" . $row['deptname'] . "' readonly><br><br>";
    echo "<label>Status:</label><br>";  
    echo "<select name='status'>";
    echo "<option value='in-cabin'>In cabin</option>";
    echo "<option value='in-class'>In class</option>";
    echo "<option value='out-of-cabin'>Out of cabin</option>";
    echo "<option value='absent'>Absent</option>";
    echo "</select>";
    echo "<label>Description:</label><br>";
    echo "<textarea rows=9 cols=10 name='description'></textarea>";
    echo "<br><br><input type='submit' value='Update Status' name='update_status'>";
    echo "</form>";
  if(isset($_POST['update_status'])){
    $status=$_POST['status'];
    $description=$_POST['description'];
    $update_sql="UPDATE `faculty_cabin` SET `status`='$status',`description`='$description' WHERE fid=$faculty_id";
    $update_res=mysqli_query($con,$update_sql);
    if($update_res){
        echo "<script>alert('Status updated successfully');</script>";
    }
    else{
        echo "<script>alert('Failed to update status');</script>";
    }
  }
    
}
?>
    
  </div>
</body>
</html>