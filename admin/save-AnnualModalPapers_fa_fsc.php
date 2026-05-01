<?php
include "config.php";
session_start();

if(isset($_FILES['fileToUpload'])){
    $errors = array();

    $file_name = $_FILES['fileToUpload']['name'];
    $file_size = $_FILES['fileToUpload']['size'];
    $file_tmp = $_FILES['fileToUpload']['tmp_name'];
    $file_type = $_FILES['fileToUpload']['type'];
    
    $file_ext_arr = explode('.', $file_name);
    $file_ext = strtolower(end($file_ext_arr)); // get the file extension

    $extensions = array("jpeg","jpg","png","pdf");

    // Correct file extension check
    if(!in_array($file_ext, $extensions)){
        $errors[] = "This file extension is not allowed. Please choose a JPEG, PNG, or PDF file.";
    }

    // File size check (2MB max)
    if($file_size > 2097152){
        $errors[] = "File size must be 2MB or lower.";
    }

    if(empty($errors)){
        move_uploaded_file($file_tmp, "upload/".$file_name);
    } else {
        print_r($errors);
        die();
    }
}

// Get form inputs
$title = mysqli_real_escape_string($conn, $_POST['post_title']);
$status = mysqli_real_escape_string($conn, $_POST['status']); // new status input
$date = date("d M, Y");

// Insert into database
$sql = "INSERT INTO AnnualModalPapers_fa_fsc (AnnualModalPapers_fa_fsc_file, Title, date, status)
        VALUES ('{$file_name}', '{$title}', '{$date}', '{$status}')";

if(mysqli_query($conn, $sql)){
    header("Location: {$hostname}/admin/AnnualModalPapers_fa_fsc.php");
    exit();
} else {
    echo "<div class='alert alert-danger'>Query Failed: " . mysqli_error($conn) . "</div>";
}
?>
