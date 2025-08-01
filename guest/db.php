<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "guest_house";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
