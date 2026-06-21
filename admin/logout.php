<?php
include '../paritial/navbar_admin.php';
session_start();
session_unset();
session_destroy();
header("location: ../login.php");

?>