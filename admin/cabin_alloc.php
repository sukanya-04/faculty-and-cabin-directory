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
    .card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 25px;
            margin: 20px;
            min-width: 350px;
            min-height: 250px;
            display: inline-block;
            vertical-align: top;
            box-shadow: 2px 2px 6px #aaa;
        }
        .card h3 { margin: 10px;
            padding:15px;
            color: #2c3e50;
            font-size: 2em;
    }
        .card p { margin: 5px 0;
            color: #555;
            font-size: 1.1em;
            padding: 10px;
    }
        .assign-link {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background: #007BFF;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }
     .assign-link:hover { background: #0056b3; }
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
    <div class="main-content">
        <h1>Cabin Allocation</h1>
        <?php
        $sql = "SELECT * FROM faculty WHERE fid NOT IN (SELECT fid FROM faculty_cabin)";
        $res=mysqli_query($con,$sql);
        $row=mysqli_num_rows($res);
        if($row>0){
            while($row=mysqli_fetch_assoc($res)){
            echo "<div class='card'>
            <h3>".$row['fname']."</h3>
            <p>Email: ".$row['femail']."</p>
            <a class='assign-link' href='assign_cabin.php?fid=".$row['fid']."'>Assign Cabin</a>
            </div>";
            } 
        } 
        else {
        echo "<p style='text-align:center;'>All faculty have cabins allocated.</p>";
        } 
        ?>
    </div>

</body>
</html>