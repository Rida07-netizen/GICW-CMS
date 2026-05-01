<?php
include('connect.php'); // Make sure $conn is defined

// Check if form submitted
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])){

    $id           = intval($_POST['id']);
    $vision       = mysqli_real_escape_string($conn, trim($_POST['vision']));
    $mission      = mysqli_real_escape_string($conn, trim($_POST['mission']));
    $introduction = mysqli_real_escape_string($conn, trim($_POST['introduction']));
    $oldimage     = $_POST['oldimage'];

    $image_name = $oldimage;

    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
        $image_tmp  = $_FILES['image']['tmp_name'];
        $original   = $_FILES['image']['name'];
        $image_size = $_FILES['image']['size'];

        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png'];

        if(!in_array($ext, $allowed)){
            die("Only JPG, JPEG, PNG images allowed");
        }

        if($image_size > 2097152){
            die("Image size must be less than 2MB");
        }

        // Unique image name
        $image_name = time().'_'.$original;

        if(!move_uploaded_file($image_tmp, "upload/".$image_name)){
            die("Image upload failed");
        }

        // Delete old image
        if(!empty($oldimage) && file_exists("upload/".$oldimage)){
            unlink("upload/".$oldimage);
        }
    }

    // Update database
    $sql = "UPDATE about_department SET
            vision='$vision',
            mission='$mission',
            introduction='$introduction',
            image='$image_name'
            WHERE id=$id";

    if(mysqli_query($conn, $sql)){
        header("Location: about_department.php?updated=1");
        exit;
    } else {
        die("Update Failed: " . mysqli_error($conn));
    }

} else {
    die("Invalid Request");
}
?>
