<?php
include 'connect.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = (int)$_GET['status'];

    $sql = "UPDATE post SET status = {$status} WHERE post_id = {$id}";
    mysqli_query($conn, $sql);

    header("Location: post.php");
    exit;
} else {
    header("Location: post.php");
    exit;
}
