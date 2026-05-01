<?php
include "config.php";

if(isset($_GET['id']) && isset($_GET['status'])){
    $id = (int)$_GET['id'];
    $status = $_GET['status'];

    if($status !== 'show' && $status !== 'hide'){
        die("Invalid status!");
    }

    $sql = "UPDATE sem_SchemeOfStudy SET status='{$status}' WHERE id={$id}";
    $result = mysqli_query($conn, $sql);

    if($result){
        header("Location: sem-SchemeOfStudy.php");
        exit;
    } else {
        die("Query Failed: " . mysqli_error($conn));
    }
} else {
    die("Missing id or status!");
}
?>
