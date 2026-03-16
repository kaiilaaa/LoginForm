<?php
  $server="localhost";
  $userid="root";
  $pwd="";
  $dbname="demo";
  $conn = mysqli_connect($server, $userid, $pwd, $dbname);

if (!$conn) 
  	die("Connection Error: " . mysqli_connect_error());
?>