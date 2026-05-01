<?php
include 'config.php';

if(isset($_GET['id']) && isset($_GET['status'])){
    $id = intval($_GET['id']);
    $status = intval($_GET['status']);

    $sql = "UPDATE schemeofstudy_graduation SET status = $status WHERE id = $id";
    if(mysqli_query($conn, $sql)){
        header("Location: graduation_schemeofstudy.php");
        exit();
    } else {
        die("Error: " . mysqli_error($conn));
    }
}
?>
