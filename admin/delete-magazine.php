<?php
include "config.php";

$post_id = $_GET['id'];
$cat_id = $_GET['catid'];

$sql1 = "SELECT * FROM magazine WHERE id = {$post_id}";
$result = mysqli_query($conn,$sql1) or die("Query Failed : Select");
$row = mysqli_fetch_assoc($result);

unlink("upload/".$row['Magazine_file']); 

$sql = "DELETE FROM magazine WHERE id = {$post_id};";

if(mysqli_multi_query($conn,$sql)){
    header ("Location:{$hostname}/admin/magazine.php");
}else{
    echo "Query Failed.";
}
?>