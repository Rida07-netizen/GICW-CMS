<?php
include "config.php";

$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE maritlist SET status = {$status} WHERE marit_id = {$id}";

if(mysqli_query($conn, $sql)){
    header("Location: maritlist.php");
}else{
    echo "Status Update Failed";
}
?>
