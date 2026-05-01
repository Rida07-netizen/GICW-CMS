<?php
include "config.php";

$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE maritlist SET status='$status' WHERE MaritList_id='$id'";
mysqli_query($conn,$sql);

header("Location: MaritList.php");
?>
