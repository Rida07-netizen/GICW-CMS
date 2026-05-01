<?php
include "config.php";

// Make sure both id and status exist
if(isset($_GET['id']) && isset($_GET['status'])){
    $id = (int)$_GET['id'];
    $status = $_GET['status'];

    // Only allow "show" or "hide"
    if($status !== 'show' && $status !== 'hide'){
        die("Invalid status value!");
    }

    // Update the magazine status
    $sql = "UPDATE magazine SET status = '{$status}' WHERE id = {$id}";
    $result = mysqli_query($conn, $sql);

    if($result){
        header("Location: magazine.php"); // Redirect back to listing
        exit;
    } else {
        die("Query Failed: " . mysqli_error($conn));
    }
} else {
    die("Missing id or status parameter!");
}
?>
