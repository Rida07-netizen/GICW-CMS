<?php
include "config.php";

if(empty($_FILES['new-image']['name'])){
    $file_name = $_POST['oldimage'];
}else {
    $errors = array();

    $file_name = $_FILES['new-image']['name'];
    $file_size = $_FILES['new-image']['size'];
    $file_tmp = $_FILES['new-image']['tmp_name'];
    $file_type = $_FILES['new-image']['type'];
    $file_ext = explode('.',$file_name); 

    $extensions =array("jpeg","jpg","png","pdf");

    // if(in_array('$file_ext','$extensions') === false)
    // {
    // $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
    // }
    if($file_size > 22220971521){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp,"upload/".$file_name);
    }else{
        print_r($errors);
        die();
    }
}




$sql = "UPDATE AnnualModalPapers_ba_bsc SET Title='{$_POST["post_title"]}', AnnualModalPapers_ba_bsc_file='{$file_name}' 
        WHERE id={$_POST["post_id"]}";

$result = mysqli_query($conn,$sql);

if($result){
    header ("Location:{$hostname}/admin/AnnualModalPapers_ba_bsc.php");
}else {
    echo "Query Failed";
} 
?>