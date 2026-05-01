<?php
include "config.php";
session_start();

if(!isset($_SESSION['user_id'])){
    die("Unauthorized Access");
}

/* ================= FEATURED IMAGE ================= */
$featured_name = "";
if(isset($_FILES['fileToUpload'])){
    $errors = array();

    $featured_name = time().'_'.$_FILES['fileToUpload']['name'];
    $file_tmp  = $_FILES['fileToUpload']['tmp_name'];
    $file_size = $_FILES['fileToUpload']['size'];
    $file_ext  = strtolower(pathinfo($featured_name, PATHINFO_EXTENSION));

    $extensions = array("jpeg","jpg","png");

    if(!in_array($file_ext, $extensions)){
        $errors[] = "Featured image must be JPG or PNG.";
    }

    if($file_size > 2097152){
        $errors[] = "Featured image size must be 2MB or less.";
    }

    if(empty($errors)){
        move_uploaded_file($file_tmp, "upload/".$featured_name);
    }else{
        print_r($errors);
        die();
    }
}

/* ================= POST DATA ================= */
$title = mysqli_real_escape_string($conn,$_POST['post_title']);
$description = mysqli_real_escape_string($conn,$_POST['postdesc']);
$category = (int)$_POST['category'];
$date = date("Y-m-d");
$author = $_SESSION['user_id'];
$status = 1; // SHOW by default

/* ================= INSERT POST ================= */
$sql = "INSERT INTO post (title, description, category, post_date, author, post_img, status)
        VALUES ('$title', '$description', $category, '$date', $author, '$featured_name', $status)";

if(mysqli_query($conn, $sql)){

    $post_id = mysqli_insert_id($conn); // 🔑 NEW POST ID

    /* ================= MULTIPLE EVENT IMAGES ================= */
    if(isset($_FILES['event_images'])){
        foreach($_FILES['event_images']['name'] as $key => $value){

            if($_FILES['event_images']['error'][$key] == 0){

                $img_name = time().'_'.$value;
                $img_tmp  = $_FILES['event_images']['tmp_name'][$key];
                $img_ext  = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

                if(in_array($img_ext, ["jpg","jpeg","png"])){
                    move_uploaded_file($img_tmp, "upload/".$img_name);

                    mysqli_query($conn,
                        "INSERT INTO event_images (post_id, image_name)
                         VALUES ($post_id, '$img_name')"
                    );
                }
            }
        }
    }

    /* ================= UPDATE CATEGORY COUNT ================= */
    mysqli_query($conn,
        "UPDATE category SET post = post + 1 WHERE category_id = $category"
    );

    header("Location: {$hostname}/admin/post.php");
    exit;

}else{
    echo "<div class='alert alert-danger'>Post Insert Failed.</div>";
}
?>
