<?php
include "config.php";
session_start();

// Check if form is submitted
if(isset($_POST['post_id'], $_POST['post_title'], $_POST['category'])) {

    // Handle file upload
    if(!empty($_FILES['new-image']['name'])) {
        $file_name = $_FILES['new-image']['name'];
        $file_tmp  = $_FILES['new-image']['tmp_name'];
        $file_size = $_FILES['new-image']['size'];

        // Get file extension safely
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ["jpeg", "jpg", "png"];

        // Validate extension
        if(!in_array($file_ext, $allowed_ext)){
            die("This extension file is not allowed. Please choose a JPG or PNG file.");
        }

        // Validate file size (max 2MB)
        if($file_size > 2097152){
            die("File size must be 2MB or lower.");
        }

        // Ensure upload folder exists
        $upload_dir = "upload/";
        if(!is_dir($upload_dir)){
            mkdir($upload_dir, 0755, true);
        }

        // Move uploaded file
        move_uploaded_file($file_tmp, $upload_dir.$file_name);

    } else {
        // If no new file uploaded, keep old file
        $file_name = isset($_POST['old_image']) ? $_POST['old_image'] : '';
    }

    // Sanitize inputs
    $post_id  = intval($_POST['post_id']);
    $title    = mysqli_real_escape_string($conn, $_POST['post_title']);
    $category = intval($_POST['category']);
    $author   = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

    // Update query
    $sql = "UPDATE maritlist 
            SET title='{$title}', 
                category={$category}, 
                author={$author}, 
                MaritList_file='{$file_name}' 
            WHERE Marit_id={$post_id}";

    $result = mysqli_query($conn, $sql);

    if($result){
        header("Location: {$hostname}/admin/MaritList.php");
        exit;
    } else {
        echo "Query Failed: " . mysqli_error($conn);
    }

} else {
    die("Required form data missing.");
}
?>
