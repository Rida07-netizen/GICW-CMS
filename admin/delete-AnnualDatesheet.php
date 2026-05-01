<?php
include "config.php";

$post_id = $_GET['id'];
$cat_id = $_GET['catid'];

$sql1 = "SELECT * FROM AnnualDatesheet WHERE id = {$post_id}";
$result = mysqli_query($conn,$sql1) or die("Query Failed : Select");
$row = mysqli_fetch_assoc($result);

unlink("upload/".$row['AnnualDatesheet_file']); 

$sql = "DELETE FROM AnnualDatesheet WHERE id = {$post_id};";

if(mysqli_multi_query($conn,$sql)){
    header ("Location:{$hostname}/admin/AnnualDatesheet.php");
}else{
    echo "Query Failed.";
}
?>