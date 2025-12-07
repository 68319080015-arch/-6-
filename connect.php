<?php

  $host = "localhost";
  $user = "root";
  $pass = "";
  $db = "cns68"; // ชื่อ database ใส่ตามที่ตัวเองตั้งไว้


  $con = mysqli_connect($host,$user,$pass,$db);

  if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
  exit();
}
