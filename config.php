<?php
$conn = mysqli_connect(
    "sql211.infinityfree.com",   // Server
    "if0_40272111",              // Username
    "2hoLPlGMEZG",    // Password
    "if0_40272111_resume_db"     // Database
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
