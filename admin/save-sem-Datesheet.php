<?php
include "config.php";
session_start();

// Function to handle file upload
function upload_file($file_input_name){
    $errors = array();

    if(isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['name'] != ""){
        $file_name = $_FILES[$file_input_name]['name'];
        $file_size = $_FILES[$file_input_name]['size'];
        $file_tmp  = $_FILES[$file_input_name]['tmp_name'];

        // Get file extension
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = array("jpeg","jpg","png","pdf");

        // Validate extension
        if(!in_array($file_ext, $allowed_ext)){
            $errors[] = "Invalid file type for $file_input_name. Allowed: jpg, jpeg, png, pdf.";
        }

        // Validate file size (2MB max)
        if($file_size > 2 * 1024 * 1024){
            $errors[] = "File size for $file_input_name must be 2MB or lower.";
        }

        if(empty($errors)){
            // Create unique file name to avoid overwriting
            $new_file_name = time() . "_" . $file_name;
            move_uploaded_file($file_tmp, "upload/" . $new_file_name);
            return $new_file_name;
        } else {
            // Print errors and stop execution
            echo "<div style='color:red;'><b>File upload errors:</b><br>";
            foreach($errors as $err){
                echo "- $err<br>";
            }
            echo "</div>";
            die();
        }
    } else {
        return null; // No file uploaded
    }
}

// Upload the datesheet file
$datesheet_file = upload_file('fileToUpload');

// Get other form data
$title = mysqli_real_escape_string($conn, $_POST['post_title']);
$date = date("d M, Y");

// Insert into database
$sql = "INSERT INTO sem_datesheet (sem_DateSheet_file, Title, date)
        VALUES ('{$datesheet_file}', '{$title}', '{$date}')";

if(mysqli_query($conn, $sql)){
    header("Location: {$hostname}/admin/sem-Datesheet.php");
    exit();
} else {
    echo "<div class='alert alert-danger'>Database Query Failed: " . mysqli_error($conn) . "</div>";
}

$conn->close();
?>
