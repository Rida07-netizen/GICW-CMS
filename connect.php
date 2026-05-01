<?php
//error_reporting(0);

$servername = "localhost";
$username = "root";
$password = "";
$db = "gicw-cms";

$con = mysqli_connect($servername, $username, $password, $db);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
//echo "Connected successfully";
?> 