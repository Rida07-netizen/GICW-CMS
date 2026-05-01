<?php
include "config.php";
session_start();

// Function to handle file upload
function uploadFile($input_name) {
    if(isset($_FILES[$input_name]) && $_FILES[$input_name]['name'] != '') {
        $file_name = $_FILES[$input_name]['name'];
        $file_tmp  = $_FILES[$input_name]['tmp_name'];
        $file_size = $_FILES[$input_name]['size'];

        // Get file extension safely
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ["jpeg","jpg","png","pdf"]; // allowed extensions

        // Validate extension
        if(!in_array($file_ext, $allowed_ext)){
            die("This file type is not allowed. Allowed: JPG, JPEG, PNG, PDF");
        }

        // Validate size (2MB max)
        if($file_size > 2097152){ // 2MB
            die("File size must be 2MB or lower");
        }

        // Ensure upload folder exists
        $upload_dir = "upload/";
        if(!is_dir($upload_dir)){
            mkdir($upload_dir, 0755, true);
        }

        // Move uploaded file
        move_uploaded_file($file_tmp, $upload_dir.$file_name);

        return $file_name; // return the saved file name
    } else {
        return ''; // no file uploaded
    }
}

// Upload Cover Page
$cover_file_name = uploadFile('cover_fileToUpload');

// Upload Prospectus File
$prospectus_file_name = uploadFile('fileToUpload');

// Sanitize other inputs
$year = mysqli_real_escape_string($conn, $_POST['post_title']);
$date = date("d M, Y");

// Insert into database
$sql = "INSERT INTO prospectus (prospectus_file, Cover_page, year, date)
        VALUES ('{$prospectus_file_name}', '{$cover_file_name}', '{$year}', '{$date}')";

if(mysqli_query($conn, $sql)){
    header("Location: {$hostname}/admin/prospectus.php");
    exit;
}else{
    echo "<div class='alert alert-danger'>Query Failed: " . mysqli_error($conn) . "</div>";
}
?>
