<?php
include '../paritial/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Faculty & Cabin Directory</title>
  <style>
    body {
          margin: 0;
          font-family: Arial, sans-serif;
          display: flex;
       }

    .main-content {
      background-color: #ecf0f1;
      padding: 20px;
      width: 80%;
      transform: translateX(25%);
      min-height: 100vh;
    }

    h1 {
      text-align: center;
      color: #333;
      margin-top: 10px;
      padding:20px;
    }
    form{
      text-align:center;
    }
    .search-box {
      text-align: center;
      margin: 20px;
      padding:15px;
      border-radius:25px;
    }
    input {
      padding: 8px;
      width: 300px;
      border: 1px solid #ccc;
      border-radius: 4px;
      margin-left:100px;
      transition: all 1s;
    }
    button {
      padding: 8px 12px;
      margin-left: 10px;
      background: #007BFF;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    button:hover {
      background: #0056b3;
    }
    input:focus{
      outline:none;
      border: 2px solid #0056b3;
    }
    .results {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      margin: 20px;
    }
    .card {
      background: white;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      margin:20px;
      width: 300px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .card h3 {
      margin: 0;
      color: #007BFF;
      padding:10px;
      font-size:40px;
    }
    .card p {
      margin: 5px 0;
      color: #555;
      font-size:20px;
      padding:10px;
    }
    .present {
      color: green;
      font-weight: bold;
    }
    .absent {
      color: red;
      font-weight: bold;
    }
      @media (max-width: 1200px) {
          .main-content {
              width: 80%;
              transform: translateX(0);
          }
      }
  </style>
</head>
<body>
  <!-- Vertical Sidebar Navbar -->
<?php
include '../paritial/navbar.php';
?>

  <!-- Main Content -->
  <div class="main-content">
    <h1>Faculty & Cabin Directory</h1>
    
    <form method="POST" action="">
    <input type="text" name="search" class="search-box" placeholder="Enter Faculty Name or ID" required>
    <button type="submit">Search</button>
  </form>
    
    
      <!-- Cards will appear here -->
      <?php

  if(isset($_POST['search'])){
    $search = $_POST['search'];

    // Query joining faculty and cabin tables
    $sql = "SELECT f.fid, f.fname, 
                   c.deptno, c.deptname, c.status,c.description
            FROM faculty f
            LEFT JOIN faculty_cabin c ON f.fid = c.fid
            WHERE f.fname LIKE '%$search%' OR c.deptno LIKE '%$search%'";

    $result = mysqli_query($con, $sql);

    if(mysqli_num_rows($result) > 0){
      echo "<div class='results' id='facultyResults'>";
        while($row = mysqli_fetch_assoc($result)){
            echo "
            <div class='card'>
                <h3>".$row['fname']."</h3>
                
                <p><strong>Department Number:</strong> ".$row['deptno']."</p>
                <p><strong>Department Name:</strong> ".$row['deptname']."</p>
                <p><strong>Status:</strong> ".$row['status']."</p>
                 <p><strong>Description:</strong> ".$row['description']."</p>
            </div>";
        }
        echo "</div>";
    } else {
        echo "<div class='results' id='facultyResults'>";
       echo " <div class='card'>
        <h3>No Result Found</h3>
        <p>Insert valid input to get result</p>
       ";
    }
}  
?>

</body>
</html>
