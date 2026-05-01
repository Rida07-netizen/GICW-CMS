<?php
include "config.php";

// Display errors for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Run only if form submitted
if(isset($_POST['submit'])) {

    // Get POST safely
    $website_name = isset($_POST['website_name']) ? mysqli_real_escape_string($conn,$_POST['website_name']) : '';
    $footer_desc  = isset($_POST['footer_desc']) ? mysqli_real_escape_string($conn,$_POST['footer_desc']) : '';
    $old_logo     = isset($_POST['old_logo']) ? $_POST['old_logo'] : '';

    // Handle file upload
    if(!empty($_FILES['logo']['name'])){
        $file_name = $_FILES['logo']['name'];
        $file_tmp  = $_FILES['logo']['tmp_name'];
        $file_size = $_FILES['logo']['size'];

        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ["jpeg","jpg","png"];

        // Validate extension
        if(!in_array($file_ext, $allowed_ext)){
            die("Invalid image type. Allowed: JPG, JPEG, PNG");
        }

        // Validate size
        if($file_size > 2097152){
            die("File size must be less than 2MB");
        }

        // Move uploaded file
        move_uploaded_file($file_tmp, "images/".$file_name);
    } else {
        $file_name = $old_logo; // Keep old logo if no new file uploaded
    }

    // Update database
    $sql = "UPDATE settings 
            SET websitename='{$website_name}', 
                logo='{$file_name}', 
                footerdesc='{$footer_desc}'";

    if(mysqli_query($conn, $sql)){
        header("Location: {$hostname}/admin/settings.php");
        exit;
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>
