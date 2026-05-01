<?php
include "config.php";

$uploadDir = "upload/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// File 1
if (empty($_FILES['new-image']['name'])) {
    $file_name = $_POST['old_image'];
} else {
    $file_name = time() . '_' . basename($_FILES['new-image']['name']);
    $file_size = $_FILES['new-image']['size'];
    $file_tmp = $_FILES['new-image']['tmp_name'];
    $file_ext = strtolower(end(explode('.', $file_name)));
    $extensions = array("jpeg", "jpg", "png");

    if(!in_array($file_ext, $extensions)){
        die("File 1 extension not allowed");
    }
    if($file_size > 2097152){
        die("File 1 size must be <= 2MB");
    }
    move_uploaded_file($file_tmp, $uploadDir . $file_name);
}

// File 2
if (empty($_FILES['new-image1']['name'])) {
    $file_name1 = $_POST['old_image1'];
} else {
    $file_name1 = time() . '_' . basename($_FILES['new-image1']['name']);
    $file_size1 = $_FILES['new-image1']['size'];
    $file_tmp1 = $_FILES['new-image1']['tmp_name'];
    $file_ext1 = strtolower(end(explode('.', $file_name1)));
    $extensions = array("jpeg", "jpg", "png");

    if(!in_array($file_ext1, $extensions)){
        die("File 2 extension not allowed");
    }
    if($file_size1 > 2097152){
        die("File 2 size must be <= 2MB");
    }
    move_uploaded_file($file_tmp1, $uploadDir . $file_name1);
}

// Update query
$sql = "UPDATE dept_schemeofstudy SET Road_Map='$file_name', Outline='$file_name1' 
        WHERE id=" . intval($_POST["department_id"]);

$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

// Redirect after success
header("Location: /GICW-CMS/admin/dept_schemeofstudy.php");
exit();
?>
