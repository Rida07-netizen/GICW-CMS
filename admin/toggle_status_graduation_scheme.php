<?php
include 'connect.php';

if(isset($_GET['id']) && isset($_GET['status'])){
    $scheme_id = $_GET['id'];
    $status = $_GET['status'];

    $sql = "UPDATE schemeofstudy_graduation SET status = '$status' WHERE id = '$scheme_id'";
    mysqli_query($conn, $sql);
}

header("Location: get_graduation_schemeofstudy.php");
exit;
?>
