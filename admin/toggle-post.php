<?php
include "config.php";

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    // Get current status
    $sql_check = "SELECT status FROM post WHERE post_id = '$id'";
    $res = mysqli_query($conn, $sql_check);

    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);
        // Flip the status
        $new_status = ($row['status'] == 'show') ? 'hide' : 'show';

        // Update
        $sql_update = "UPDATE post SET status = '$new_status' WHERE post_id = '$id'";
        mysqli_query($conn, $sql_update);
    }

    // Redirect back
    header("Location: post.php");
    exit();
}
?>