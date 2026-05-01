<?php
include "config.php";
if (isset($_FILES['fileToUpload'])) {
    $errors = array();

    $file_name = $_FILES['fileToUpload']['name'];
    $file_size = $_FILES['fileToUpload']['size'];
    $file_tmp = $_FILES['fileToUpload']['tmp_name'];
    $file_type = $_FILES['fileToUpload']['type'];
    $file_ext = explode('.', $file_name);

    $extensions = array("jpeg", "jpg", "png");

    // if(in_array('$file_ext','$extensions') === false)
    // {
    // $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
    // }
    if ($file_size > 2097152) {
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if (empty($errors) == true) {
        move_uploaded_file($file_tmp, "upload/" . $file_name);
    } else {
        print_r($errors);
        die();
    }
}
// 
if (isset($_FILES['fileToUpload1'])) {
    $errors = array();

    $file_name1 = $_FILES['fileToUpload1']['name'];
    $file_size1 = $_FILES['fileToUpload1']['size'];
    $file_tmp1 = $_FILES['fileToUpload1']['tmp_name'];
    $file_type1 = $_FILES['fileToUpload1']['type'];
    $file_ext1 = explode('.', $file_name1);

    $extensions1 = array("jpeg", "jpg", "png");

    // if(in_array('$file_ext','$extensions') === false)
    // {
    // $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
    // }
    if ($file_size1 > 2097152) {
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if (empty($errors) == true) {
        move_uploaded_file($file_tmp, "upload/" . $file_name1);
    } else {
        print_r($errors);
        die();
    }
}

session_start();

// $title = mysqli_real_escape_string($conn,$_POST['Road_Map']);
// $description = mysqli_real_escape_string($conn,$_POST['Outline']);
// $category = mysqli_real_escape_string($conn,$_POST['department_name']);
// $date = date("d M, Y");
// $author = $_SESSION['user_id'];

$sql = "INSERT INTO dept_schemeofstudy (Road_Map,Outline)
        VALUES('{$file_name}','{$file_name1}');";
if (mysqli_multi_query($conn, $sql)) {
    header("Location:{$hostname}/admin/dept_schemeofstudy.php");
} else {
    echo "<div class='alert alert-danger'>Query Failed.</div>";
}
