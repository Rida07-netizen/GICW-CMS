<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ======================
// Database Connection
// ======================
$host = "localhost";      
$user = "root";           
$password = "";           
$database = "gicw-cms"; 

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// ======================
// Form Submission Logic
// ======================
if(isset($_POST['submit'])) {
    // Sanitize inputs
    $address       = mysqli_real_escape_string($conn, $_POST['address']);
    $phone         = mysqli_real_escape_string($conn, $_POST['phone']);
    $fax           = mysqli_real_escape_string($conn, $_POST['fax']);
    $journals      = mysqli_real_escape_string($conn, $_POST['journals']);
    $conferences   = mysqli_real_escape_string($conn, $_POST['conferences']);
    $fname1        = mysqli_real_escape_string($conn, $_POST['fname']);
    $education1    = mysqli_real_escape_string($conn, $_POST['education']);
    $fdesignation1 = mysqli_real_escape_string($conn, $_POST['fdesignation']);
    $fbiography1   = mysqli_real_escape_string($conn, $_POST['fbiography']);
    $email1        = mysqli_real_escape_string($conn, $_POST['email']);
    $departmentid  = mysqli_real_escape_string($conn, $_POST['department']);

    // Handle Image
    $dir = "upload/faculty/";
    $image = $_FILES['file']['name'];
    if($image != "") {
        if(file_exists($dir.$image)) { $image = time().'_'.$image; }
        move_uploaded_file($_FILES['file']['tmp_name'], $dir.$image);
    }

    // 1. Insert Main Profile into 'facultyprofiles'
    $insert = "INSERT INTO facultyprofiles (
        department_id, name, last_education, designation, image, biography, email_id,
        address, phone, fax, journals, conferences
    ) VALUES (
        '$departmentid', '$fname1', '$education1', '$fdesignation1', '$image', '$fbiography1', '$email1',
        '$address', '$phone', '$fax', '$journals', '$conferences'
    )";

    if(mysqli_query($conn, $insert)) {
        // Teacher ki nayi ID hasil karein (e.g., 106)
        $faculty_id = mysqli_insert_id($conn);

        // 2. Handle Projects / Publications (Table: facultypublication)
        if (!empty($_POST['pub_titles'])) {
            foreach ($_POST['pub_titles'] as $pub_title) {
                if (!empty($pub_title)) {
                    $pub_title = mysqli_real_escape_string($conn, $pub_title);
                    
                    // Manual ID generate karna (Kyunke primary key auto-increment nahi hai)
                    $resID = mysqli_query($conn, "SELECT MAX(id) as max_id FROM facultypublication");
                    $rowID = mysqli_fetch_assoc($resID);
                    $new_pub_id = ($rowID['max_id'] > 0) ? $rowID['max_id'] + 1 : 1;

                    mysqli_query($conn, "INSERT INTO facultypublication (id, faculty_id, title, department_id) 
                                         VALUES ('$new_pub_id', '$faculty_id', '$pub_title', '$departmentid')");
                }
            }
        }

        // 3. Handle Seminars / Workshops (Table: facultycourses)
        if (!empty($_POST['sem_titles'])) {
            for ($i = 0; $i < count($_POST['sem_titles']); $i++) {
                if (!empty($_POST['sem_titles'][$i])) {
                    $type  = mysqli_real_escape_string($conn, $_POST['sem_types'][$i]);
                    $title = mysqli_real_escape_string($conn, $_POST['sem_titles'][$i]);
                    $univ  = mysqli_real_escape_string($conn, $_POST['sem_univs'][$i]);

                    // Manual ID generate karna courses ke liye
                    $resID2 = mysqli_query($conn, "SELECT MAX(id) as max_id FROM facultycourses");
                    $rowID2 = mysqli_fetch_assoc($resID2);
                    $new_course_id = ($rowID2['max_id'] > 0) ? $rowID2['max_id'] + 1 : 1;

                    mysqli_query($conn, "INSERT INTO facultycourses (id, faculty_id, type, title, university, department_id) 
                                         VALUES ('$new_course_id', '$faculty_id', '$type', '$title', '$univ', '$departmentid')");
                }
            }
        }

        echo "<script>alert('Record Added Successfully'); window.location='get_fucalty_data.php';</script>";
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Add Faculty Member</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style>
        .wrapper{ width: 750px; margin: 20px auto; background: #fff; padding: 30px; box-shadow: 0px 0px 15px #ccc; border-radius: 8px; }
        .dynamic-section { background: #fdfdfd; padding: 15px; border: 1px solid #ddd; margin-bottom: 20px; border-left: 5px solid #337ab7; }
        textarea { resize: vertical; }
        h2 { border-bottom: 2px solid #337ab7; padding-bottom: 10px; margin-bottom: 25px; color: #337ab7; }
    </style>
</head>
<body style="background:#f4f4f4;">
<div class="wrapper">
    <h2>Add Faculty Record</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="form-group"><label>Name</label><input type="text" name="fname" class="form-control" required></div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group"><label>Education</label><input type="text" name="education" class="form-control" required></div>
            </div>
            <div class="col-md-6">
                <div class="form-group"><label>Designation</label><input type="text" name="fdesignation" class="form-control" required></div>
            </div>
        </div>

        <div class="form-group"><label>Biography</label><textarea name="fbiography" class="form-control" rows="4"></textarea></div>
        <div class="form-group"><label>Email ID</label><input type="email" name="email" class="form-control" required></div>
        
        <div class="row">
            <div class="col-md-6"><div class="form-group"><label>Address</label><input type="text" name="address" class="form-control"></div></div>
            <div class="col-md-6"><div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control"></div></div>
        </div>

        <div class="row">
            <div class="col-md-6"><div class="form-group"><label>Journal Counts</label><input type="number" name="journals" class="form-control" value="0"></div></div>
            <div class="col-md-6"><div class="form-group"><label>Conference Counts</label><input type="number" name="conferences" class="form-control" value="0"></div></div>
        </div>

        <div class="form-group"><label>Add Image</label><input type="file" name="file" class="form-control" required></div>

        <div class="dynamic-section">
            <h4>Projects / Publications</h4>
            <div id="pub_area">
                <div class="form-group">
                    <input type="text" name="pub_titles[]" class="form-control" placeholder="Enter Publication Title">
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-info" onclick="addPub()">+ Add More</button>
        </div>

        <div class="dynamic-section">
            <h4>Seminars / Workshops</h4>
            <div id="sem_area">
                <div class="row" style="margin-bottom:10px;">
                    <div class="col-md-3">
                        <select name="sem_types[]" class="form-control">
                            <option>Seminar</option>
                            <option>Workshop</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="sem_titles[]" class="form-control" placeholder="Title">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="sem_univs[]" class="form-control" placeholder="University">
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-info" onclick="addSem()">+ Add More</button>
        </div>

        <div class="form-group">
            <label>Department</label>
            <select name="department" class="form-control" required>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM department");
                while($row = mysqli_fetch_assoc($res)) {
                    echo '<option value="'.$row['department_id'].'">'.$row['department_name'].'</option>';
                }
                ?>
            </select>
        </div>

        <hr>
        <input type="submit" name="submit" class="btn btn-primary btn-lg" value="Save">
        <a href="get_fucalty_data.php" class="btn btn-default btn-lg">Cancel</a>
    </form>
</div>

<script>
function addPub() {
    var div = document.createElement('div');
    div.className = 'form-group';
    div.style.marginTop = '5px';
    div.innerHTML = '<input type="text" name="pub_titles[]" class="form-control" placeholder="Enter Publication Title">';
    document.getElementById('pub_area').appendChild(div);
}

function addSem() {
    var div = document.createElement('div');
    div.className = 'row';
    div.style.marginBottom = '10px';
    div.innerHTML = '<div class="col-md-3"><select name="sem_types[]" class="form-control"><option>Seminar</option><option>Workshop</option></select></div>' +
                    '<div class="col-md-5"><input type="text" name="sem_titles[]" class="form-control" placeholder="Title"></div>' +
                    '<div class="col-md-4"><input type="text" name="sem_univs[]" class="form-control" placeholder="University"></div>';
    document.getElementById('sem_area').appendChild(div);
}
</script>
</body>
</html>