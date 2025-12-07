<?php
session_start();
session_unset(); 
session_destroy(); 
header("Location: login.php"); // ส่งกลับไปหน้า Login
exit();
?>