<?php
include "config.php";

if(isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    $sql = "UPDATE annualsyllbus_ba_bsc SET status='{$status}' WHERE id={$id}";
    if(mysqli_query($conn, $sql)){
        header("Location: annualsyllbus_ba_bsc.php");
        exit();
    } else {
        echo "Query Failed: ".mysqli_error($conn);
    }
} else {
    echo "Invalid Request!";
}
?>
