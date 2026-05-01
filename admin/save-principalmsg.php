<?php
include "config.php";

if(isset($_POST['submit'])){

    $name = mysqli_real_escape_string($conn, $_POST['website_name']);
    $msg  = mysqli_real_escape_string($conn, $_POST['footer_desc']);
    $old_image = $_POST['old_logo'];

    // NEW IMAGE CHECK
    if(!empty($_FILES['principal']['name'])){

        $file_name = time() . "_" . $_FILES['principal']['name'];
        $file_size = $_FILES['principal']['size'];
        $file_tmp  = $_FILES['principal']['tmp_name'];

        if($file_size > 2097152){
            die("File size must be 2MB or less");
        }

        move_uploaded_file($file_tmp, "upload/" . $file_name);

        // delete old image
        if(file_exists("upload/" . $old_image)){
            unlink("upload/" . $old_image);
        }

    } else {
        $file_name = $old_image;
    }

    $sql = "UPDATE principalmsg 
            SET Principal_Name='$name',
                Principal_img='$file_name',
                Principal_msg='$msg'";

    if(mysqli_query($conn, $sql)){
        header("Location: {$hostname}/admin/principalmsg.php?success=1");
        exit;
    } else {
        echo "Query Failed";
    }
}
?>
