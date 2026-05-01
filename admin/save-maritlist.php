<?php
include "config.php";

if(isset($_POST['submit'])){

    /* =========================
       COVER IMAGE
    ========================= */

    if(!empty($_FILES['logo1']['name'])){

        $cover_ext = strtolower(pathinfo($_FILES['logo1']['name'], PATHINFO_EXTENSION));
        $allowed   = ["jpg","jpeg","png"];

        if(!in_array($cover_ext,$allowed)){
            die("Cover image type not allowed");
        }

        if($_FILES['logo1']['size'] > 2097152){
            die("Cover image too large");
        }

        $cover_name = time().'_'.$_FILES['logo1']['name'];
        move_uploaded_file($_FILES['logo1']['tmp_name'], "images/".$cover_name);

        // delete old cover
        if(!empty($_POST['old_logo1']) && file_exists("images/".$_POST['old_logo1'])){
            unlink("images/".$_POST['old_logo1']);
        }

    }else{
        $cover_name = $_POST['old_logo1'];
    }

    /* =========================
       NEWSLETTER FILE
    ========================= */

    if(!empty($_FILES['logo2']['name'])){

        $file_ext = strtolower(pathinfo($_FILES['logo2']['name'], PATHINFO_EXTENSION));
        $allowed  = ["jpg","jpeg","png","pdf"];

        if(!in_array($file_ext,$allowed)){
            die("Newsletter file type not allowed");
        }

        if($_FILES['logo2']['size'] > 2097152){
            die("Newsletter file too large");
        }

        $newsletter_file = time().'_'.$_FILES['logo2']['name'];
        move_uploaded_file($_FILES['logo2']['tmp_name'], "images/".$newsletter_file);

        // delete old file
        if(!empty($_POST['old_logo2']) && file_exists("images/".$_POST['old_logo2'])){
            unlink("images/".$_POST['old_logo2']);
        }

    }else{
        $newsletter_file = $_POST['old_logo2'];
    }

    /* =========================
       DATABASE UPDATE
    ========================= */

    $sql = "UPDATE newsletter SET
            cover_image = '{$cover_name}',
            Newsletter_file = '{$newsletter_file}'
            WHERE id = 1";

    if(mysqli_query($conn,$sql)){
        header("Location: newsletter.php");
        exit;
    }else{
        echo "Update Failed: ".mysqli_error($conn);
    }
}
?>
