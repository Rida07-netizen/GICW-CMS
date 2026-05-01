<?php
include "config.php";

if(isset($_GET['id']) && isset($_GET['status'])){
    $id = (int)$_GET['id'];
    $status = $_GET['status'] === 'show' ? 'show' : 'hide';

    $sql = "UPDATE gallery SET status='{$status}' WHERE id={$id}";
    if(mysqli_query($conn, $sql)){
        header("Location: gallery.php");
        exit();
    } else {
        echo "Error updating status: " . mysqli_error($conn);
    }
} else {
    header("Location: gallery.php");
    exit();
}
?>
