<?php include('heeader.php');?>

<?php
include "connect.php";

if(empty($_FILES['new-image']['name'])){
    $file_name = $_POST['oldimage'];
}else {
    $errors = array();

    $file_name = $_FILES['new-image']['name'];
    $file_size = $_FILES['new-image']['size'];
    $file_tmp = $_FILES['new-image']['tmp_name'];
    $file_type = $_FILES['new-image']['type'];
    $file_ext = explode('.',$file_name); 

    $extensions =array("jpeg","jpg","png","pdf");

    // if(in_array('$file_ext','$extensions') === false)
    // {
    // $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
    // }
    if($file_size > 22220971521){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp,"upload/".$file_name);
    }else{
        print_r($errors);
        die();
    }
}

$sql = "UPDATE  facultyprofiles  SET name='{$_POST["name"]}',last_education='{$_POST["last_education"]}',designation='{$_POST["designation"]}', image='{$file_name}',biography='{$_POST["biography"]}',email_id='{$_POST["email_id"]}' 
        WHERE id={$_POST["id"]}";

$result = mysqli_query($con,$sql);

if($result){
    header("location: get_fucalty_data.php");
}else {
    echo "Query Failed";
} 
?>