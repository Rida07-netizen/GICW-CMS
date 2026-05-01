<?php
include "config.php";

if(isset($_GET['id']) && isset($_GET['status'])){
    $id = $_GET['id'];
    $status = $_GET['status'];

    $sql = "UPDATE annualsyllbus SET status='{$status}' WHERE id={$id}";
    $result = mysqli_query($conn, $sql);

    if($result){
        header("Location: AnnualSyllbus.php");
        exit();
    } else {
        echo "Query Failed: " . mysqli_error($conn);
    }
} else {
    echo "Invalid Request.";
}
?>
