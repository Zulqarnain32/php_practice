<?php
  $host = "localhost";
  $user = "root";
  $password = "";
  $dbname = "userdb";

  $conn = mysqli_connect($host,$user,$password,$dbname);
  if(!$conn){
    die("connection failed");
  }

  echo "connection successfull";
?>