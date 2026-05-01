<?php
include "config.php";

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id         = (int) $_GET['id'];
    $status     = (int) $_GET['status'];
    $new_status = ($status == 1) ? 0 : 1;

    $sql = "UPDATE about_department SET status = $new_status WHERE id = $id";
    mysqli_query($conn, $sql) or die("Query Failed.");
}

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
header("Location: about_insert_data.php?page=$page");
exit;
?>