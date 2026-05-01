<?php
include "connect.php"; // your DB connection

if(isset($_POST['save'])) {

    $facultyid   = mysqli_real_escape_string($con, $_POST['faculty']);
    $type        = mysqli_real_escape_string($con, $_POST['type']);
    $title       = mysqli_real_escape_string($con, $_POST['title']);
    $university  = mysqli_real_escape_string($con, $_POST['university']);
    $semester    = mysqli_real_escape_string($con, $_POST['semester']);
    $department  = mysqli_real_escape_string($con, $_POST['department']);

    if($facultyid != "" && $type != "" && $title != "" && $university != "" && $semester != "" && $department != "") {
        $sql = "INSERT INTO facultycourses (faculty_id, type, title, university, semester, department_id) 
                VALUES ('$facultyid', '$type', '$title', '$university', '$semester', '$department')";

        if(mysqli_query($con, $sql)) {
            header("Location: get_course.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error: ".mysqli_error($con)."</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>All fields are required.</div>";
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
            width: 500px;
            margin: 20px auto;
        }
        .form-group input, .form-group select {
            width: 100%;
        }
        .btn-group {
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="page-header">
                    <h2>Add Course</h2>
                </div>
                <p>Please fill this form and submit to add a course.</p>

                <form action="" method="post">

                    <!-- Faculty Dropdown with Groups -->
                    <div class="form-group">
                        <label>Faculty</label>
                        <select name="faculty" class="form-control" required>
                            <option disabled selected>Select Faculty</option>
                            <optgroup label="Faculty of Sciences">
                                <?php
                                $sql1 = "SELECT id, name FROM facultyprofiles WHERE department_id IN (1,2,3,4,5) ORDER BY name ASC";
                                $res1 = mysqli_query($con, $sql1);
                                while($row1 = mysqli_fetch_assoc($res1)){
                                    echo "<option value='{$row1['id']}'>{$row1['name']}</option>";
                                }
                                ?>
                            </optgroup>
                            <optgroup label="Faculty of Arts & Social Sciences">
                                <?php
                                $sql2 = "SELECT id, name FROM facultyprofiles WHERE department_id IN (6,7,8,9,10) ORDER BY name ASC";
                                $res2 = mysqli_query($con, $sql2);
                                while($row2 = mysqli_fetch_assoc($res2)){
                                    echo "<option value='{$row2['id']}'>{$row2['name']}</option>";
                                }
                                ?>
                            </optgroup>
                            <optgroup label="Faculty of Linguistics">
                                <?php
                                $sql3 = "SELECT id, name FROM facultyprofiles WHERE department_id IN (11,12,13) ORDER BY name ASC";
                                $res3 = mysqli_query($con, $sql3);
                                while($row3 = mysqli_fetch_assoc($res3)){
                                    echo "<option value='{$row3['id']}'>{$row3['name']}</option>";
                                }
                                ?>
                            </optgroup>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Type</label>
                        <input type="text" name="type" class="form-control" required placeholder="Type">
                    </div>

                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="Title">
                    </div>

                    <div class="form-group">
                        <label>University</label>
                        <input type="text" name="university" class="form-control" required placeholder="University">
                    </div>

                    <div class="form-group">
                        <label>Semester</label>
                        <input type="text" name="semester" class="form-control" required placeholder="Semester">
                    </div>

                    <!-- Department Dropdown -->
                    <div class="form-group">
                        <label>Department</label>
                        <select name="department" class="form-control" required>
                            <option disabled selected>Select Department</option>
                            <?php
                            $dep_sql = "SELECT department_id, department_name FROM department ORDER BY department_name ASC";
                            $dep_result = mysqli_query($con, $dep_sql);
                            while($drow = mysqli_fetch_assoc($dep_result)){
                                echo "<option value='{$drow['department_id']}'>{$drow['department_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Save Button -->
                    <div class="form-group btn-group">
                        <input type="submit" name="save" class="btn btn-primary" value="Save">
                        <a href="get_course.php" class="btn btn-default">Cancel</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
