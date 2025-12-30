




<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "resume_db"; // ✅ your actual database name

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

