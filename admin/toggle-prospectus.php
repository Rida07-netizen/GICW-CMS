<?php
include "config.php";

$id = (int)$_GET['id'];
$status = ($_GET['status'] == 'show') ? 'show' : 'hide';

$sql = "UPDATE prospectus SET status='$status' WHERE id=$id";

if(mysqli_query($conn, $sql)){
    header("Location: prospectus.php");
}else{
    echo "Failed to update status";
}
?>
