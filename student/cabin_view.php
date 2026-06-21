<?php
include '../paritial/config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Faculty and Cabin Directory</title>
    <link rel="stylesheet" href="paritial/style.css">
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
            height: 100vh;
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
         @media (max-width: 1200px) {
        .content {
            width: 80%;
            transform: translateX(0);
        }
    }
    </style>
</head>
<body>
    <?php include '../paritial/navbar.php';?>
    
   
    <div class="content">
        <table>
            <caption>Faculty and Cabin Directory</caption>
            <tr>
                <th>Faculty Name</th>
                <th>Department</th>
                <th>Cabin Number</th>
                <th>Status</th>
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
        if($r['status']=='in-cabin'){
            echo "<td style='color:green;'>".$r['status']."</td></tr>";
        }
        else if($r['status']=='out-of-cabin' || $r['status']=='in-class'){
            echo "<td style='color:orange;'>".$r['status']."</td></tr>";
        }
        else if($r['status']=='absent'){
            echo "<td style='color:red;'>".$r['status']."</td></tr>";
        }
        
        }
    }

    ?>
   
       
    </table>
</div>
</body>
</html>
