<?php
include '../paritial/config.php';

if (isset($_GET['sid'])) {
    $id = $_GET['sid'];

    
    $sql1 = "DELETE FROM student WHERE stud_id = $id";
    mysqli_query($con, $sql1);


    echo "<script>alert('Record deleted successfully'); window.location='student_management.php';</script>";
} else {
    echo "No student ID provided.";
}
?>
