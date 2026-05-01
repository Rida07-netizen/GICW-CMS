<?php
include "config.php";

$post_id = $_GET['id'];

$sql1 = "SELECT * FROM gallery WHERE id = {$post_id}";
$result = mysqli_query($conn,$sql1) or die("Query Failed : Select");
$row = mysqli_fetch_assoc($result);

unlink("upload/".$row['Cover_photo']); 

$sql = "DELETE FROM gallery WHERE id = {$post_id};";

if(mysqli_multi_query($conn,$sql)){
    header ("Location:{$hostname}/admin/gallery.php");
}else{
    echo "Query Failed.";
}
?>