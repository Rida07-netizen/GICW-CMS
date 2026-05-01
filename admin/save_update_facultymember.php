<?php
include('connect.php'); // $conn must be defined

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    // 1. Capture basic info
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $last_education = mysqli_real_escape_string($conn, $_POST['last_education']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $biography = mysqli_real_escape_string($conn, $_POST['biography']);
    $email_id = mysqli_real_escape_string($conn, $_POST['email_id']);
    $oldimage = $_POST['oldimage'];
    
    // Department ID is needed for child tables
    $dept_id = isset($_POST['dept_id']) ? (int)$_POST['dept_id'] : 0;

    // 2. Capture additional info
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $fax = mysqli_real_escape_string($conn, $_POST['fax']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $journals = (int)$_POST['journals'];
    $conferences = (int)$_POST['conferences'];

    // 3. Handle image upload
    if (isset($_FILES['new-image']) && $_FILES['new-image']['name'] != '') {
        $errors = [];
        $image_name = $_FILES['new-image']['name'];
        $image_tmp = $_FILES['new-image']['tmp_name'];
        $image_size = $_FILES['new-image']['size'];
        $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($image_ext, $allowed_ext)) {
            $errors[] = "Invalid image type. Only JPG, JPEG, PNG, GIF allowed.";
        }

        if ($image_size > 2 * 1024 * 1024) { // 2MB
            $errors[] = "Image size must be less than 2MB.";
        }

        if (empty($errors)) {
            $new_image_name = uniqid() . '.' . $image_ext;
            move_uploaded_file($image_tmp, "upload/faculty/" . $new_image_name);
            $image_to_save = $new_image_name;

            if ($oldimage && file_exists("upload/faculty/".$oldimage)) {
                unlink("upload/faculty/".$oldimage);
            }
        } else {
            $image_to_save = $oldimage; 
        }
    } else {
        $image_to_save = $oldimage; 
    }

    // 4. Update Main Faculty Profile
    $sql = "UPDATE facultyprofiles SET 
            name=?, last_education=?, designation=?, image=?, biography=?, 
            email_id=?, phone=?, fax=?, address=?, journals=?, conferences=? 
            WHERE id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssiii", 
        $name, $last_education, $designation, $image_to_save, 
        $biography, $email_id, $phone, $fax, $address, 
        $journals, $conferences, $id
    );

    if ($stmt->execute()) {
        
        // 5. Update Publications (Delete and Re-insert logic)
        mysqli_query($conn, "DELETE FROM facultypublication WHERE faculty_id = $id");
        if (!empty($_POST['pub_titles'])) {
            foreach ($_POST['pub_titles'] as $pub_title) {
                if (!empty(trim($pub_title))) {
                    $pub_title = mysqli_real_escape_string($conn, $pub_title);
                    
                    // Manual ID calculation as table is not auto-increment
                    $resID = mysqli_query($conn, "SELECT MAX(id) as max_id FROM facultypublication");
                    $rowID = mysqli_fetch_assoc($resID);
                    $new_pub_id = ($rowID['max_id'] > 0) ? $rowID['max_id'] + 1 : 1;

                    mysqli_query($conn, "INSERT INTO facultypublication (id, faculty_id, title, department_id) 
                                         VALUES ('$new_pub_id', '$id', '$pub_title', '$dept_id')");
                }
            }
        }

        // 6. Update Seminars / Workshops (Delete and Re-insert logic)
        mysqli_query($conn, "DELETE FROM facultycourses WHERE faculty_id = $id");
        if (!empty($_POST['sem_titles'])) {
            for ($i = 0; $i < count($_POST['sem_titles']); $i++) {
                if (!empty(trim($_POST['sem_titles'][$i]))) {
                    $type  = mysqli_real_escape_string($conn, $_POST['sem_types'][$i]);
                    $title = mysqli_real_escape_string($conn, $_POST['sem_titles'][$i]);
                    $univ  = mysqli_real_escape_string($conn, $_POST['sem_univs'][$i]);

                    // Manual ID calculation
                    $resID2 = mysqli_query($conn, "SELECT MAX(id) as max_id FROM facultycourses");
                    $rowID2 = mysqli_fetch_assoc($resID2);
                    $new_course_id = ($rowID2['max_id'] > 0) ? $rowID2['max_id'] + 1 : 1;

                    mysqli_query($conn, "INSERT INTO facultycourses (id, faculty_id, type, title, university, department_id) 
                                         VALUES ('$new_course_id', '$id', '$type', '$title', '$univ', '$dept_id')");
                }
            }
        }

        echo "<script>alert('Faculty record updated successfully!');</script>";
        echo "<script>window.location.href='get_fucalty_data.php';</script>";
    } else {
        echo "<p style='color:red;'>Update failed: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
} else {
    die("Invalid access.");
}
?>