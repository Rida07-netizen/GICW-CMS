<?php
include "config.php";

if(empty($_FILES['new-cover-image']['name'])){
    $cover_file_name = $_POST['OldCoverImage'];
}else {
    $errors = array();

    $cover_file_name = $_FILES['new-cover-image']['name'];
    $cover_file_size = $_FILES['new-cover-image']['size'];
    $cover_file_tmp = $_FILES['new-cover-image']['tmp_name'];
    $cover_file_type = $_FILES['new-cover-image']['type'];
    $cover_file_ext = explode('.',$cover_file_name); 

    $extensions =array("jpeg","jpg","png","pdf");

    // if(in_array('$file_ext','$extensions') === false)
    // {
    // $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
    // }
    if($cover_file_size > 22220971521){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($cover_file_tmp,"upload/".$cover_file_name);
    }else{
        print_r($errors);
        die();
    }
}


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




$sql = "UPDATE magazine SET year='{$_POST["post_title"]}', Magazine_file='{$file_name}', Cover_page='{$cover_file_name}' 
        WHERE id={$_POST["post_id"]}";

$result = mysqli_query($conn,$sql);

if($result){
    header ("Location:{$hostname}/admin/magazine.php");
}else {
    echo "Query Failed";
} 
?>