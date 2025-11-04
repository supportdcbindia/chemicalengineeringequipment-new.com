<?php
$servername = "localhost";
$username = "u545326384_verito";
$password = "veritoDb@2024";
$dbname = "u545326384_verito";
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
   
?>