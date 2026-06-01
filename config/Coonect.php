<?php
$host = "127.0.0.1";
$user = "root";
$pass = "root";
$db   = "ujian25rasya";

$conn = mysqli_connect($host, $user, $pass, $db);

if ($conn->connect_error){
    die ("connection failed :" . $conn->connect_error);
  }