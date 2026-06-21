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
  padding: 10px 0;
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
  <?php include '../paritial/navbar.php'; 
  session_start();
  $sid=$_SESSION['stud_id'];
  ?>

  <!-- Main Content -->
  <div class="main-content">
    <h1>Student Profile</h1>

    <!-- Example Student Profile Card -->
     <?php
      $sql="select * from student where stud_id='$sid'";
      $result=mysqli_query($con,$sql);
      $row=mysqli_fetch_assoc($result);
    ?>
   <div class="profile-card">
        <img src="../paritial/avatar.webp" alt="Profile Avatar" class="avatar">
        <div class="info">
          <p><strong>Name:</strong> <span class="highlight"><?php echo $row['stud_name']; ?></span></p>
          <p><strong>Email:</strong> <span class="highlight"><?php echo $row['stud_email']; ?></span></p>
          <p><strong>Course:</strong> <span class="highlight"><?php echo $row['stud_course']; ?></span></p>
           <a href="edit_profile.php?id=<?php echo $sid; ?>" class="tag">Edit Profile</a>
        </div>
      </div>
</body>
</html>
