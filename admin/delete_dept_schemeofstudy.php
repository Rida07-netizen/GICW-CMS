<?php
include "config.php";

$post_id = $_GET['id'];
$cat_id = $_GET['catid'];

$sql1 = "SELECT * FROM dept_schemeofstudy WHERE id = {$post_id}";
$result = mysqli_query($conn, $sql1) or die("Query Failed : Select");
$row = mysqli_fetch_assoc($result);

unlink("upload/" . $row['Road_Map'], "upload/" . $row['Outline']);

$sql = "DELETE FROM dept_schemeofstudy WHERE  id = {$post_id};";
if (mysqli_multi_query($conn, $sql)) {
    header("Location:{$hostname}/admin/dept_schemeofstudy_data.php");
} else {
    echo "Query Failed.";
}
