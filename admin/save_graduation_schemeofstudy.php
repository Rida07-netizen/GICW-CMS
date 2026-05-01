<?php
include 'config.php'; // database connection

if(isset($_POST['save'])){

    $department_id = $_POST['department_id'];

    // Handle Outline PDF
    if(isset($_FILES['outline']) && $_FILES['outline']['error'] == 0){
        $outline_name = time().'_'.$_FILES['outline']['name'];
        $outline_tmp  = $_FILES['outline']['tmp_name'];
        move_uploaded_file($outline_tmp, "pdf/".$outline_name);
    } else {
        $outline_name = null;
    }

    // Handle Roadmap PDF
    if(isset($_FILES['roadmap']) && $_FILES['roadmap']['error'] == 0){
        $roadmap_name = time().'_'.$_FILES['roadmap']['name'];
        $roadmap_tmp  = $_FILES['roadmap']['tmp_name'];
        move_uploaded_file($roadmap_tmp, "pdf/".$roadmap_name);
    } else {
        $roadmap_name = null;
    }

    // Insert into database
    $sql = "INSERT INTO schemeofstudy_graduation (department_id, outline, roadmap) 
            VALUES ('$department_id', '$outline_name', '$roadmap_name')";

    if(mysqli_query($conn, $sql)){
        // Redirect to listing page after successful save
        header("Location: get_graduation_schemeofstudy.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>
