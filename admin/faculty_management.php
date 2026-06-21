<?php include '../paritial/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
        }
        .content {
            padding: 20px;
            background-color: #ecf0f1;
            width: 80%;
            transform: translateX(25%);
            min-height: 100vh;
        }

        table {
            width: 80%;
            border-collapse: collapse;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #333;
            padding: 20px;
            text-align: center;
            font-size: 1.2em;
        }
        th {
            background-color: #2828f0;
            color: white;
            padding:20px;
        }
        
        caption {
            font-size: 1.5em;
            margin-bottom: 10px;
        }
        a{
            color: #007BFF;
            text-decoration: none;S
        }
         @media (max-width: 1200px) {
        .content {
            width: 80%;
            transform: translateX(0);
        }
    }
    </style>
</head>
<body>
     <?php include '../paritial/navbar_admin.php'; ?>
     <div class="content">
        <table>
            <caption>Faculty and Cabin Directory</caption>
            <tr>
                <th>Faculty Name</th>
                <th>Department</th>
                <th>Cabin Number</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        <tr>
            
    <?php

    $s="select * from faculty";
    $res=mysqli_query($con,$s);
    $num=mysqli_num_rows($res);
    while($row=mysqli_fetch_assoc($res)){
        $sql="select * from faculty_cabin where fid=".$row['fid']."";
        $rs=mysqli_query($con,$sql);
        if($r=mysqli_fetch_assoc($rs)){
        echo "<tr>";
        echo "<td>".$row['fname']."</td>";
        echo "<td>".$r['deptname']."</td>";
        echo "<td>".$r['deptno']."</td>";
        echo "<td class='status-in'>".$r['status']."</td>";
        echo "<td><a href='edit_faculty.php?fid=".$row['fid']."'>Edit</a> | <a href='delete_faculty.php?fid=".$row['fid']."'>Delete</a></td>";
        echo "</tr>";
        }
        
    }

    ?>
   
       
    </table>
</div>
</body>
</html>