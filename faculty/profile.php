<?php require '../paritial/config.php';?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Profile</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #f4f4f9;
      display: flex;
    }

    /* Main content */
    .main-content {
      margin-left: 240px; /* space for sidebar */
      padding: 20px;
      flex: 1;
      min-height: 100vh;
    }

    h1 {
      text-align: center;
      color: #333;
      margin-top: 30px;
    }

    /* Student Profile Card */
   .profile-card {
  background: white;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  padding: 30px;
  max-width: 400px;
  text-align: center;
  margin: 40px auto;
}

.avatar {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  margin-bottom: 20px;
}

.highlight {
  color: #1976d2;
  font-weight: 600;
}

.tag {
  background-color: #1976d2;
  color: white;
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 14px;
}
.info p{
  margin: 20px;
  font-size: 18px;
}
.info a{
  display: inline-block;
  margin-top: 20px;
  background-color: #1976d2;
  color: white;
  padding: 10px 20px;
  border-radius: 5px;
  text-decoration: none;

} 
  </style>
</head>
<body>
  
  <!-- Sidebar Navbar -->
  <?php include '../paritial/navbar_faculty.php'; 
  session_start();
  $fid=$_SESSION['faculty_id'];
  ?>

  <!-- Main Content -->
  <div class="main-content">
    <h1>Faculty Profile</h1>

    <!-- Example Faculty Profile Card -->
     <?php
      $sql = "SELECT f.fname, f.femail, c.deptno, c.deptname
        FROM faculty f 
        LEFT JOIN faculty_cabin c ON f.fid = c.fid 
        WHERE f.fid=$fid";
      $result=mysqli_query($con,$sql);
      $row=mysqli_fetch_assoc($result);

    ?>
   <div class="profile-card">
        <img src="../paritial/avatar.webp" alt="Profile Avatar" class="avatar">
        <div class="info">
          <p><strong>Name:</strong> <span class="highlight"><?php echo $row['fname']; ?></span></p>
          <p><strong>Email:</strong> <span class="highlight"><?php echo $row['femail']; ?></span></p>
          <?php
          if(empty($row['deptno'])){
            echo "<p><strong>Deptartment No:</strong> <span class='tag'>Not Assigned</span></p>";
          }
          else{
            echo "<p><strong>Deptartment No:</strong> <span class='tag'>".$row['deptno']."</span></p>";
            echo "<p><strong>Department Name:</strong> <span class='tag'>".$row['deptname']."</span></p>";
          }
           ?>
           <a href="edit_profile.php?id=<?php echo $fid; ?>" class="tag">Edit Profile</a>
       
        </div>
      </div>
</body>
</html>
