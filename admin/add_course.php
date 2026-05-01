<?php
include "connect.php";

// ======================
// Form Submission
// ======================
if(isset($_POST['save'])) {

    $facultyid   = mysqli_real_escape_string($con, $_POST['faculty']);
    $type        = mysqli_real_escape_string($con, $_POST['type']);
    $title       = mysqli_real_escape_string($con, $_POST['title']);
    $university  = mysqli_real_escape_string($con, $_POST['university']);
    $semester    = mysqli_real_escape_string($con, $_POST['semester']);
    $department  = mysqli_real_escape_string($con, $_POST['department']);

    if($facultyid!="" && $type!="" && $title!="" && $university!="" && $semester!="" && $department!="") {
        $sql = "INSERT INTO facultycourses (faculty_id, type, title, university, semester, department_id) 
                VALUES ('$facultyid', '$type', '$title', '$university', '$semester', '$department')";

        if(mysqli_query($con, $sql)) {
            header("Location: get_course.php");
            exit();
        } else {
            echo "ERROR: Could not execute query. " . mysqli_error($con);
        }
    } else {
        echo "<div style='color:red;'>All fields are required.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Course</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style>
        .wrapper {
            width: 600px;
            margin: 20px auto;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <h2>Add Course</h2>
                <p>Please fill this form and submit to add a course.</p>

                <form method="post" action="" enctype="multipart/form-data">

                    <!-- Faculty Dropdown -->
                    <div class="form-group">
                        <label>Faculty</label>
                        <select name="faculty" class="form-control" required>
                            <option disabled selected>Select Faculty</option>
                            <?php
                            // Fetch faculty grouped by faculty_group
                            $sql = "SELECT id, name, faculty_group FROM facultyprofiles ORDER BY faculty_group, name";
                            $res = mysqli_query($con, $sql);

                            $current_group = "";
                            while($row = mysqli_fetch_assoc($res)) {
                                if($row['faculty_group'] != $current_group) {
                                    if($current_group != "") {
                                        echo "</optgroup>";
                                    }
                                    $current_group = $row['faculty_group'];
                                    echo "<optgroup label='{$current_group}'>";
                                }
                                echo "<option value='{$row['id']}'>{$row['name']}</option>";
                            }
                            if($current_group != "") {
                                echo "</optgroup>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Course Type -->
                    <div class="form-group">
                        <label>Type</label>
                        <input type="text" name="type" class="form-control" placeholder="Course Type" required>
                    </div>

                    <!-- Course Title -->
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Course Title" required>
                    </div>

                    <!-- University -->
                    <div class="form-group">
                        <label>University</label>
                        <input type="text" name="university" class="form-control" placeholder="University" required>
                    </div>

                    <!-- Semester -->
                    <div class="form-group">
                        <label>Semester</label>
                        <input type="text" name="semester" class="form-control" placeholder="Semester" required>
                    </div>

                    <!-- Department Dropdown -->
                    <div class="form-group">
                        <label>Department</label>
                        <select name="department" class="form-control" required>
                            <option disabled selected>Select Department</option>
                            <?php
                            $sql = "SELECT department_id, department_name FROM department ORDER BY department_name";
                            $res = mysqli_query($con, $sql);
                            while($row = mysqli_fetch_assoc($res)) {
                                echo "<option value='{$row['department_id']}'>{$row['department_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Save Button -->
                    <input type="submit" name="save" class="btn btn-primary" value="Save">
                    <a href="get_course.php" class="btn btn-default">Cancel</a>

                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
