<?php
include "config.php";
if(isset($_FILES['fileToUpload'])){
    $errors = array();

    $file_name = $_FILES['fileToUpload']['name'];
    $file_size = $_FILES['fileToUpload']['size'];
    $file_tmp = $_FILES['fileToUpload']['tmp_name'];
    $file_type = $_FILES['fileToUpload']['type'];
    $file_ext = explode('.',$file_name); 

    $extensions =array("jpeg","jpg","png","pdf");

    if(in_array('$file_ext','$extensions') === false)
    {
    $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
    }
    if($file_size > 2222097152){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp,"upload/".$file_name);
    }else{
        print_r($errors);
        die();
    }
}

session_start();

$year = mysqli_real_escape_string($conn,$_POST['post_title']);
$date = date("d M, Y");

$sql = "INSERT INTO AnnualModalPapers_ba_bsc (AnnualModalPapers_ba_bsc_file,Title,date)
        VALUES('{$file_name}','{$year}','{$date}');";
// $sql .="UPDATE category SET post = post +1 WHERE category_id = {$category}";
if(mysqli_multi_query($conn,$sql)){
    header ("Location:{$hostname}/admin/AnnualModalPapers_ba_bsc.php");
}else{
    echo "<div class='alert alert-danger'>Query Failed.</div>";
}
?>