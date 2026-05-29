<?php
$host = "sql308.ezyro.com";
$user = "ezyro_40903311";
$pass = "Admin@123";
$db   = "ezyro_40903311_billsdata";   // ✅ database name

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
