<?php
include "config.php";

$post_id  = $_POST['post_id'];
$title    = mysqli_real_escape_string($conn, $_POST['post_title']);
$desc     = mysqli_real_escape_string($conn, $_POST['postdesc']);
$category = $_POST['category'];
$old_img  = $_POST['old_image'];

if(!empty($_FILES['new-image']['name'])){

    $file_name = time().'_'.$_FILES['new-image']['name'];
    $file_tmp  = $_FILES['new-image']['tmp_name'];
    $file_size = $_FILES['new-image']['size'];

    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed = array("jpg","jpeg","png");

    if(!in_array($ext, $allowed)){
        die("Only JPG, JPEG, PNG allowed");
    }

    if($file_size > 2097152){
        die("Image must be less than 2MB");
    }

    move_uploaded_file($file_tmp, "upload/".$file_name);

    // delete old image
    if(file_exists("upload/".$old_img)){
        unlink("upload/".$old_img);
    }

}else{
    $file_name = $old_img;
}

$sql = "UPDATE post SET 
        title='$title',
        description='$desc',
        category='$category',
        post_img='$file_name'
        WHERE post_id=$post_id";

if(mysqli_query($conn,$sql)){
    header("Location: {$hostname}/admin/post.php");
}else{
    echo "Update Failed";
}
?>
