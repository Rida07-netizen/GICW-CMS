<?php
// Include database connection
include '../config.php'; // adjust path if needed

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1️⃣ Get form data
    $department_id = $_POST['department'];

    // 2️⃣ Handle file uploads
    $uploadsDir = '../uploads/'; // Make sure this folder exists
    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0777, true); // Create folder if it doesn't exist
    }

    // Prepare filenames (prefix with timestamp to avoid conflicts)
    $outline = time() . '_' . basename($_FILES['outline']['name']);
    $roadmap = time() . '_' . basename($_FILES['roadmap']['name']);

    $outlinePath = $uploadsDir . $outline;
    $roadmapPath = $uploadsDir . $roadmap;

    // Move uploaded files
    if (!move_uploaded_file($_FILES['outline']['tmp_name'], $outlinePath)) {
        die("Failed to upload Outline file.");
    }

    if (!move_uploaded_file($_FILES['roadmap']['tmp_name'], $roadmapPath)) {
        die("Failed to upload Roadmap file.");
    }

    // 3️⃣ Insert data into database
    $sql = "INSERT INTO schemeofstudy_graduation (department_id, outline, roadmap) 
            VALUES ('$department_id', '$outline', '$roadmap')";

    if (mysqli_query($conn, $sql)) {
        // 4️⃣ Redirect to Graduate Scheme Of Study page after success
        // Adjust this path to match your project folder
        header("Location: /GICW-CMS/admin/add_graduation_schemeofstudy.php");
        exit();
    } else {
        die("Database Error: " . mysqli_error($conn));
    }
}
?>
