<?php
include "config.php";

if(isset($_GET['id']) && isset($_GET['status'])){
    $id = (int)$_GET['id'];
    $status = mysqli_real_escape_string($conn, $_GET['status']);

    $sql = "UPDATE facultyprofiles SET status='{$status}' WHERE id={$id}";
    if(mysqli_query($conn, $sql)){
        header("Location: get_fucalty_data.php");
        exit();
    } else {
        echo "Query Failed: " . mysqli_error($conn);
    }
} else {
    header("Location: get_fucalty_data.php");
    exit();
}
?>
