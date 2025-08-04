<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "contact";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->error) {
    die("Connection failed: " . $conn->error);
}
// echo "Connection Successfully";
?>