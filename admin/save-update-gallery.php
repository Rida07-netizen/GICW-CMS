<?php
include "config.php";

if(empty($_FILES['new-cover-image']['name'])){
    $cover_file_name = $_POST['old_cover_image'];
}else {
    $errors = array();

    $cover_file_name = $_FILES['new-cover-image']['name'];
    $cover_file_size = $_FILES['new-cover-image']['size'];
    $cover_file_tmp = $_FILES['new-cover-image']['tmp_name'];
    $cover_file_type = $_FILES['new-cover-image']['type'];
    $cover_file_ext = explode('.',$cover_file_name); 

    $cover_extensions =array("jpeg","jpg","png");

    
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

if(empty($_FILES['new-image1']['name'])){
    $file_name1 = $_POST['old_image1'];
}else {
    $errors = array();

    $file_name1 = $_FILES['new-image1']['name'];
    $file_size1 = $_FILES['new-image1']['size'];
    $file_tmp1 = $_FILES['new-image1']['tmp_name'];
    $file_type1 = $_FILES['new-image1']['type'];
    $file_ext1 = explode('.',$file_name1); 

    $extensions1 =array("jpeg","jpg","png");

    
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

if(empty($_FILES['new-image2']['name'])){
    $file_name2 = $_POST['old_image2'];
}else {
    $errors = array();

    $file_name2 = $_FILES['new-image2']['name'];
    $file_size2 = $_FILES['new-image2']['size'];
    $file_tmp2 = $_FILES['new-image2']['tmp_name'];
    $file_type2 = $_FILES['new-image2']['type'];
    $file_ext2 = explode('.',$file_name2); 

    $extensions2 =array("jpeg","jpg","png");

    
    if($file_size2 > 2097252){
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

if(empty($_FILES['new-image3']['name'])){
    $file_name3 = $_POST['old_image3'];
}else {
    $errors = array();

    $file_name3 = $_FILES['new-image3']['name'];
    $file_size3 = $_FILES['new-image3']['size'];
    $file_tmp3 = $_FILES['new-image3']['tmp_name'];
    $file_type3 = $_FILES['new-image3']['type'];
    $file_ext3 = explode('.',$file_name3); 

    $extensions3 =array("jpeg","jpg","png");

   
    if($file_size3 > 2097352){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp3,"upload/".$file_name3);
    }else{
        print_r($errors);
        die();
    }
}

// photo 4

if(empty($_FILES['new-image4']['name'])){
    $file_name4 = $_POST['old_image4'];
}else {
    $errors = array();

    $file_name4 = $_FILES['new-image4']['name'];
    $file_size4 = $_FILES['new-image4']['size'];
    $file_tmp4 = $_FILES['new-image4']['tmp_name'];
    $file_type4 = $_FILES['new-image4']['type'];
    $file_ext4 = explode('.',$file_name4); 

    $extensions4 =array("jpeg","jpg","png");

    
    if($file_size4 > 2097452){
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

if(empty($_FILES['new-image5']['name'])){
    $file_name5 = $_POST['old_image5'];
}else {
    $errors = array();

    $file_name5 = $_FILES['new-image5']['name'];
    $file_size5 = $_FILES['new-image5']['size'];
    $file_tmp5 = $_FILES['new-image5']['tmp_name'];
    $file_type5 = $_FILES['new-image5']['type'];
    $file_ext5 = explode('.',$file_name5); 

    $extensions5 =array("jpeg","jpg","png");

    
    if($file_size5 > 2097552){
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

if(empty($_FILES['new-image6']['name'])){
    $file_name6 = $_POST['old_image6'];
}else {
    $errors = array();

    $file_name6 = $_FILES['new-image6']['name'];
    $file_size6 = $_FILES['new-image6']['size'];
    $file_tmp6 = $_FILES['new-image6']['tmp_name'];
    $file_type6 = $_FILES['new-image6']['type'];
    $file_ext6 = explode('.',$file_name6); 

    $extensions6 =array("jpeg","jpg","png");

    
    if($file_size6 > 2097652){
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


if(empty($_FILES['new-image7']['name'])){
    $file_name7 = $_POST['old_image7'];
}else {
    $errors = array();

    $file_name7 = $_FILES['new-image7']['name'];
    $file_size7 = $_FILES['new-image7']['size'];
    $file_tmp7 = $_FILES['new-image7']['tmp_name'];
    $file_type7 = $_FILES['new-image7']['type'];
    $file_ext7 = explode('.',$file_name7); 

    $extensions7 =array("jpeg","jpg","png");

    
    if($file_size7 > 2097752){
        $errors[] = "FIle size must be 2MB or lower.";
    }
    if(empty($errors) == true){
        move_uploaded_file($file_tmp7,"upload/".$file_name7);
    }else{
        print_r($errors);
        die();
    }
}


$sql = "UPDATE gallery SET bio='{$_POST["post_title"]}',Cover_photo='{$cover_file_name}',Photo_1='{$file_name1}',Photo_2='{$file_name2}',Photo_3='{$file_name3}',Photo_4='{$file_name4}',Photo_5='{$file_name5}',Photo_6='{$file_name6}',Photo_7='{$file_name7}' 
        WHERE id={$_POST["post_id"]}";

$result = mysqli_query($conn,$sql);

if($result){
    header ("Location:{$hostname}/admin/gallery.php");
}else {
    echo "Query Failed........";
} 
?>