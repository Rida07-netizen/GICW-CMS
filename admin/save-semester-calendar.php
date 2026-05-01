<?php
include "config.php";

if(empty($_FILES['logo1']['name'])){
    $file_name1 = $_POST['old_logo1'];
}else {
    $errors = array();

    $file_name1 = $_FILES['logo1']['name'];
    $file_size1 = $_FILES['logo1']['size'];
    $file_tmp1 = $_FILES['logo1']['tmp_name'];
    $file_type1 = $_FILES['logo1']['type'];
    $exp1 = explode('.',$file_name1); 
    $file_ext1 = end($exp1);

    $extensions1 =array("jpeg","jpg","png");

    // if(in_array('$file_ext','$extensions') === false)
    // {
    // $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
    // }
    if($file_size1 > 2097152){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp1,"images/".$file_name1);
    }else{
        print_r($errors);
        die();
    }
}

if(empty($_FILES['logo2']['name'])){
    $file_name2 = $_POST['old_logo2'];
}else {
    $errors = array();

    $file_name2 = $_FILES['logo2']['name'];
    $file_size2 = $_FILES['logo2']['size'];
    $file_tmp2 = $_FILES['logo2']['tmp_name'];
    $file_type2 = $_FILES['logo2']['type'];
    $exp2 = explode('.',$file_name2); 
    $file_ext2 = end($exp2);

    $extensions2 =array("jpeg","jpg","png");

    // if(in_array('$file_ext','$extensions') === false)
    // {
    // $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
    // }
    if($file_size2 > 2097152){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp2,"images/".$file_name2);
    }else{
        print_r($errors);
        die();
    }
}

$sql = "UPDATE semester_calendar SET spring_calendar_title='{$_POST["website_name1"]}', spring_cal_img ='{$file_name1}',fall_calendar_title	='{$_POST["website_name2"]}', fall_cal_img ='{$file_name2}'"; 
$result = mysqli_query($conn,$sql);

$result = mysqli_query($conn,$sql);

if($result){
    header ("Location:{$hostname}/admin/Semester-calendar.php");
}else {
    echo "Query Failed";
} 
?>