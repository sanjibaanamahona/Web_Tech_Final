<?php
$host = "localhost";
$username = "root";
$password = "#Sayem2026";
$database = "Admission_Orbit";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
    3306
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>