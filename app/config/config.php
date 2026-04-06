<?php
date_default_timezone_set('Asia/Manila');
$servername = "Localhost";
$username = "root";
$password = "";
$database = "dentaclinic";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error)  {
    die("Connection failed: " . $conn->connect_error);
}
?>