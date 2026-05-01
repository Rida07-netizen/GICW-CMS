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

        // Get file extension as string
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = array("jpeg","jpg","png","pdf");

        // Validate file type
        if(!in_array($file_ext, $allowed_ext)){
            $errors[] = "Invalid file type. Allowed: jpg, jpeg, png, pdf.";
        }

        // Validate file size (2MB max)
        if($file_size > 2 * 1024 * 1024){
            $errors[] = "File size must be 2MB or lower.";
        }

        if(empty($errors)){
            // Make file name unique to avoid overwriting
            $new_file_name = time() . "_" . $file_name;
            move_uploaded_file($file_tmp, "upload/" . $new_file_name);
            return $new_file_name;
        } else {
            // Display errors and stop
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

// Upload the Annual Datesheet
$uploaded_file = upload_file('fileToUpload');

// Get other form data
$year = mysqli_real_escape_string($conn, $_POST['post_title']);
$date = date("d M, Y");

// Insert into database
$sql = "INSERT INTO AnnualDatesheet (AnnualDatesheet_file, Title, date)
        VALUES ('{$uploaded_file}', '{$year}', '{$date}')";

if(mysqli_query($conn, $sql)){
    header("Location: {$hostname}/admin/AnnualDatesheet.php");
    exit();
} else {
    echo "<div class='alert alert-danger'>Database Query Failed: " . mysqli_error($conn) . "</div>";
}

$conn->close();
?>
