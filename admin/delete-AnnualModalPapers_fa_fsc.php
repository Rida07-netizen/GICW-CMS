<?php
include "config.php";

$post_id = $_GET['id'];
$cat_id = $_GET['catid'];

$sql1 = "SELECT * FROM AnnualModalPapers_fa_fsc WHERE id = {$post_id}";
$result = mysqli_query($conn,$sql1) or die("Query Failed : Select");
$row = mysqli_fetch_assoc($result);

unlink("upload/".$row['AnnualModalPapers_fa_fsc_file']); 

$sql = "DELETE FROM AnnualModalPapers_fa_fsc WHERE id = {$post_id};";

if(mysqli_multi_query($conn,$sql)){
    header ("Location:{$hostname}/admin/AnnualModalPapers_fa_fsc.php");
}else{
    echo "Query Failed.";
}
?>