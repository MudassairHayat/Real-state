<?php
$host = "localhost";   // XAMPP ka default host
$user = "root";        // XAMPP ka default user
$pass = "";            // default password blank hota hai
$dbname = "dreamhomes"; // apna database ka naam yahan likho

$conn = mysqli_connect($host, $user, $pass, $dbname);

// Connection check
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
