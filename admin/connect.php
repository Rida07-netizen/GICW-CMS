<?php
$hostname = "http://localhost/GICW-CMS";

// Database credentials
$db_host = "localhost";
$db_user = "root";
$db_pass = "";  // Empty because default XAMPP root has no password
$db_name = "gicw-cms";

// Create connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("<strong>Database Connection Failed:</strong> " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
