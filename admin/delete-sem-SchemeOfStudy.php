<?php
include "config.php";

$post_id = $_GET['id'];
$cat_id = $_GET['catid'];

$sql1 = "SELECT * FROM sem_SchemeOfStudy WHERE id = {$post_id}";
$result = mysqli_query($conn,$sql1) or die("Query Failed : Select");
$row = mysqli_fetch_assoc($result);

unlink("upload/".$row['sem_SchemeOfStudy_file']); 

$sql = "DELETE FROM sem_SchemeOfStudy WHERE id = {$post_id};";

if(mysqli_multi_query($conn,$sql)){
    header ("Location:{$hostname}/admin/sem-SchemeOfStudy.php");
}else{
    echo "Query Failed.";
}
?>