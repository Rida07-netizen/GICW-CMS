<?php
include "config.php";

$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE gallery SET status = $status WHERE id = $id";

if(mysqli_query($conn, $sql)){
    header("Location: gallery.php");
}else{
    echo "Status update failed";
}
?>
