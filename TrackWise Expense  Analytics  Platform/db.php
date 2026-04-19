<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "trackwise_db";

$conn = mysqli_connect("localhost", "root", "", "expense_tracker");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>