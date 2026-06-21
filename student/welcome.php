<?php
    include '../paritial/config.php';
    session_start();
    if(!isset($_SESSION['studname'])){
        header('Location: ../login.php');
    }
    else{
        $studname=$_SESSION['studname'];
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
      height: 100vh;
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
    .card-container {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .card {
      margin: 40px 20px 20px 30px;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      flex: 1;
      min-width: 400px;
      text-align: center;
    }

    .card h3 {
      margin-bottom: 10px;
      color: #2c3e50;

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
    <?php include '../paritial/navbar.php';?>

    <?php

    $s="select * from faculty";
    $res=mysqli_query($con,$s);
    $row=mysqli_num_rows($res);

    ?>
   
    <!-- Main Content -->
  <div class="main-content">
    <h1>Welcome, <?php echo $studname; ?></h1>
    <p>Here’s a quick overview of the Cabin & Faculty Management system.</p>

    <div class="card-container">
      <div class="card">
        <h3>Total Faculty</h3>
        <p><?php echo $row; ?></p>
      </div>
      <div class="card">
        <h3>faculty in cabin</h3>
        <?php
        $sql="select * from faculty_cabin where status='in-cabin'";
        $res=mysqli_query($con,$sql);
        $row=mysqli_num_rows($res);
        
        ?>
        <p><?php echo $row; ?></p>
        
      </div>
      <div class="card">
        <h3>Absentee</h3>
        <?php
        $sql="select * from faculty_cabin where status='absent'";
        $res=mysqli_query($con,$sql);
        $num=mysqli_num_rows($res);
        while($row=mysqli_fetch_assoc($res)){
          $fid=$row['fid'];
          $sql1="select fname from faculty where fid='$fid'";
          $res1=mysqli_query($con,$sql1);
          $row1=mysqli_fetch_assoc($res1);
          echo "<p>".$row1['fname']."</p>";
          
        }
        ?>
       
      </div>
     
    </div>
  </div>
</body>
</html>