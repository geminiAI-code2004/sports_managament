<?php
$host = "localhost";
$user = "root";;
$pass = "";
$db_name = "sports_management"; // Make sure this matches your MySQL database name in phpMyAdmin

$conn = new mysqli($host, $user, $pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>