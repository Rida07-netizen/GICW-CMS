<?php
include "config.php";

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    $sql = "UPDATE magazine SET status = {$status} WHERE id = {$id}";
    $result = mysqli_query($conn, $sql) or die("Query Failed.");

    // Redirect back to magazine page
    header("Location: magazine.php");
    exit;
} else {
    header("Location: magazine.php");
    exit;
}
?>
