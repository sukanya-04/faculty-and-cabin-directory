<?php
include '../paritial/navbar.php';
session_start();
session_unset();
session_destroy();
header("location: ../login.php");

?>