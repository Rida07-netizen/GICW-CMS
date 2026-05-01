<?php
include "config.php";

// Check if form submitted
if(isset($_POST['submit'])) {

    $intermediate_year = $_POST['INTERMEDIATE'];
    $intermediate_desc = $_POST['INTERMEDIATE_desc'];
    $graduation_year = $_POST['GRADUATION'];
    $graduation_desc = $_POST['GRADUATION_desc'];

    // Prepared statement for security
    $stmt = $conn->prepare("UPDATE `admission-policy` 
                            SET INTERMEDIATE_Year=?, INTERMEDIATE_desc=?, GRADUATION_year=?, GRADUATION_desc=? 
                            LIMIT 1");
    $stmt->bind_param("ssss", $intermediate_year, $intermediate_desc, $graduation_year, $graduation_desc);

    if($stmt->execute()){
        header("Location: {$hostname}/admin/Admission-policy.php");
        exit();
    } else {
        echo "Query Failed: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
