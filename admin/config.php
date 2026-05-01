<?php
$hostname = "http://localhost/GICW-CMS";
$db_host = "localhost";
$db_user = "root";
$db_pass = "";  // leave blank for XAMPP default
$db_name = "gicw-cms";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
