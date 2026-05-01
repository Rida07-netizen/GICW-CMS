<?php
include "config.php";

$post_id = $_GET['id'];
$cat_id = $_GET['catid'];

$sql1 = "SELECT * FROM annualsyllbus_ba_bsc WHERE id = {$post_id}";
$result = mysqli_query($conn,$sql1) or die("Query Failed : Select");
$row = mysqli_fetch_assoc($result);

unlink("upload/".$row['annualsyllbus_ba_bsc_file']); 

$sql = "DELETE FROM annualsyllbus_ba_bsc WHERE id = {$post_id};";

if(mysqli_multi_query($conn,$sql)){
    header ("Location:{$hostname}/admin/annualsyllbus_ba_bsc.php");
}else{
    echo "Query Failed.";
}
?>