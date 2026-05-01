<?php
include "config.php";
if(isset($_FILES['cover_fileToUpload'])){
    $errors = array();

    $cover_file_name = $_FILES['cover_fileToUpload']['name'];
    $cover_file_size = $_FILES['cover_fileToUpload']['size'];
    $cover_file_tmp = $_FILES['cover_fileToUpload']['tmp_name'];
    $cover_file_type = $_FILES['cover_fileToUpload']['type'];
    $cover_file_ext = explode('.',$cover_file_name); 

    $cover_extensions =array("jpeg","jpg","png");

    // if(in_array('$file_ext','$extensions') === false)
    // {
    // $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
    // }
    if($cover_file_size > 2097152){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($cover_file_tmp,"upload/".$cover_file_name);
    }else{
        print_r($errors);
        die();
    }
}
// photo 1

if(isset($_FILES['fileToUpload1'])){
    $errors = array();

    $file_name1 = $_FILES['fileToUpload1']['name'];
    $file_size1 = $_FILES['fileToUpload1']['size'];
    $file_tmp1 = $_FILES['fileToUpload1']['tmp_name'];
    $file_type1 = $_FILES['fileToUpload1']['type'];
    $file_ext1 = explode('.',$file_name1); 

    $extensions1 =array("jpeg","jpg","png");

    // if(in_array('$file_ext','$extensions') === false)
    // {
    // $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
    // }
    if($file_size1 > 2097152){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp1,"upload/".$file_name1);
    }else{
        print_r($errors);
        die();
    }
}
// photo 2
if(isset($_FILES['fileToUpload2'])){
    $errors = array();

    $file_name2 = $_FILES['fileToUpload2']['name'];
    $file_size2 = $_FILES['fileToUpload2']['size'];
    $file_tmp2 = $_FILES['fileToUpload2']['tmp_name'];
    $file_type2 = $_FILES['fileToUpload2']['type'];
    $file_ext2 = explode('.',$file_name2); 

    $extensions2 =array("jpeg","jpg","png");

    // if(in_array('$file_ext','$extensions') === false)
    // {
    // $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
    // }
    if($file_size2 > 2097152){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp2,"upload/".$file_name2);
    }else{
        print_r($errors);
        die();
    }
}
// photo 3
if(isset($_FILES['fileToUpload3'])){
    $errors = array();

    $file_name3 = $_FILES['fileToUpload3']['name'];
    $file_size3 = $_FILES['fileToUpload3']['size'];
    $file_tmp3 = $_FILES['fileToUpload3']['tmp_name'];
    $file_type3 = $_FILES['fileToUpload3']['type'];
    $file_ext3 = explode('.',$file_name3); 

    $extensions3 =array("jpeg","jpg","png");

    
    if($file_size3 > 2097152){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp1,"upload/".$file_name3);
    }else{
        print_r($errors);
        die();
    }
}
// photo 4
if(isset($_FILES['fileToUpload4'])){
    $errors = array();

    $file_name4 = $_FILES['fileToUpload4']['name'];
    $file_size4 = $_FILES['fileToUpload4']['size'];
    $file_tmp4 = $_FILES['fileToUpload4']['tmp_name'];
    $file_type4 = $_FILES['fileToUpload4']['type'];
    $file_ext4 = explode('.',$file_name4); 

    $extensions4 =array("jpeg","jpg","png");

    
    if($file_size4 > 2097152){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp4,"upload/".$file_name4);
    }else{
        print_r($errors);
        die();
    }
}
// photo 5
if(isset($_FILES['fileToUpload5'])){
    $errors = array();

    $file_name5 = $_FILES['fileToUpload5']['name'];
    $file_size5 = $_FILES['fileToUpload5']['size'];
    $file_tmp5 = $_FILES['fileToUpload5']['tmp_name'];
    $file_type5 = $_FILES['fileToUpload5']['type'];
    $file_ext5 = explode('.',$file_name5); 

    $extensions5 =array("jpeg","jpg","png");

    
    if($file_size5 > 2097152){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp5,"upload/".$file_name5);
    }else{
        print_r($errors);
        die();
    }
}

// photo 6
if(isset($_FILES['fileToUpload6'])){
    $errors = array();

    $file_name6 = $_FILES['fileToUpload6']['name'];
    $file_size6 = $_FILES['fileToUpload6']['size'];
    $file_tmp6 = $_FILES['fileToUpload6']['tmp_name'];
    $file_type6 = $_FILES['fileToUpload6']['type'];
    $file_ext6 = explode('.',$file_name6); 

    $extensions6 =array("jpeg","jpg","png");

    
    if($file_size6 > 2097152){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp6,"upload/".$file_name6);
    }else{
        print_r($errors);
        die();
    }
}
// photo 7
if(isset($_FILES['fileToUpload7'])){
    $errors = array();

    $file_name7 = $_FILES['fileToUpload7']['name'];
    $file_size7 = $_FILES['fileToUpload7']['size'];
    $file_tmp7 = $_FILES['fileToUpload7']['tmp_name'];
    $file_type7 = $_FILES['fileToUpload7']['type'];
    $file_ext7 = explode('.',$file_name7); 

    $extensions7 =array("jpeg","jpg","png");

    
    if($file_size7 > 2097152){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp7,"upload/".$file_name7);
    }else{
        print_r($errors);
        die();
    }
}


session_start();

$title = mysqli_real_escape_string($conn,$_POST['post_title']);
$date = date("d M, Y");
$author = $_SESSION['user_id'];

$sql = "INSERT INTO gallery (bio,gallery_date,author,Cover_photo,Photo_1,Photo_2,Photo_3,Photo_4,Photo_5,Photo_6,Photo_7)
        VALUES('{$title}','{$date}',{$author},'{$cover_file_name}','{$file_name1}','{$file_name2}','{$file_name3}','{$file_name4}','{$file_name5}','{$file_name6}','{$file_name7}');";
if(mysqli_multi_query($conn,$sql)){
    header ("Location:{$hostname}/admin/gallery.php");
}else{
    echo "<div class='alert alert-danger'>Query Failed.</div>";
}
?>