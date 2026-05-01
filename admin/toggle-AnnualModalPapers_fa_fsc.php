<?php
include "config.php";

if(isset($_GET['id']) && isset($_GET['status'])){
    $id = $_GET['id'];
    $status = $_GET['status'];

    $sql = "UPDATE AnnualModalPapers_fa_fsc SET status='$status' WHERE id=$id";
    if(mysqli_query($conn, $sql)){
        header("Location: AnnualModalPapers_fa_fsc.php");
        exit();
    } else {
        echo "Query Failed: ".mysqli_error($conn);
    }
} else {
    echo "Invalid Request!";
}
?>
