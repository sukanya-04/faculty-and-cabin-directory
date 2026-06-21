<?php
include '../paritial/config.php';

if (isset($_GET['fid'])) {
    $id = $_GET['fid'];

    // Delete from faculty_cabin first (to avoid foreign key issues if constraints exist)
    $sql1 = "DELETE FROM faculty_cabin WHERE fid = $id";
    mysqli_query($con, $sql1);

    // Delete from faculty table
    $sql2 = "DELETE FROM faculty WHERE fid = $id";
    mysqli_query($con, $sql2);

    echo "<script>alert('Record deleted successfully'); window.location='faculty_management.php';</script>";
} else {
    echo "No faculty ID provided.";
}
?>
