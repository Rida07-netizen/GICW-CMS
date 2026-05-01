<?php
include "config.php";

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id     = (int) $_GET['id'];
    $status = (int) $_GET['status'];

    // Flip the status: if currently 1 (visible) make 0 (hidden), and vice‑versa
    $new_status = ($status == 1) ? 0 : 1;

    $sql = "UPDATE category SET status = $new_status WHERE category_id = $id";
    mysqli_query($conn, $sql) or die("Query Failed.");
}

// Redirect back to the page the user came from (preserves pagination)
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
header("Location: category.php?page=$page");
exit;
?>