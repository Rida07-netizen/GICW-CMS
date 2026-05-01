<?php
include "connect.php"; // Make sure $con is your database connection

if (isset($_POST['save'])) {
    $facultyid  = mysqli_real_escape_string($con, $_POST['facultyid']);
    $title      = mysqli_real_escape_string($con, $_POST['title']);
    $department = mysqli_real_escape_string($con, $_POST['department']);

    if ($facultyid != "" && $title != "" && $department != "") {
        $sql = "INSERT INTO facultypublication (faculty_id, title, department_id) 
                VALUES ('$facultyid', '$title', '$department')";

        if (mysqli_query($con, $sql)) {
            // Record added successfully, redirect to list page
            header("Location: get_publication.php?msg=success");
            exit();
        } else {
            $error_msg = "ERROR: Could not execute query. " . mysqli_error($con);
        }
    } else {
        $error_msg = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Record</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style type="text/css">
        .wrapper {
            width: 500px;
            margin: 0 auto;
        }
        .error-msg {
            color: red;
            margin-bottom: 10px;
        }
        .success-msg {
            color: green;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-header">
                        <h2>Create Record</h2>
                    </div>
                    <p>Please fill this form and submit to add faculty publication record to the database.</p>

                    <?php
                    if (isset($error_msg)) {
                        echo "<div class='error-msg'>{$error_msg}</div>";
                    }
                    ?>

                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="form-group">
                            <label for="facultyid">Faculty ID</label>
                            <input type="text" name="facultyid" id="facultyid" class="form-control" required placeholder="Faculty ID">
                        </div>

                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control" required placeholder="Publication Title">
                        </div>

                        <div class="form-group">
                            <label for="department">Department</label>
                            <select name="department" id="department" class="form-control" required>
                                <option disabled selected>Select Department</option>
                                <?php
                                $dept_sql = "SELECT * FROM department";
                                $dept_result = mysqli_query($con, $dept_sql) or die("Query Failed: " . mysqli_error($con));

                                if (mysqli_num_rows($dept_result) > 0) {
                                    while ($row = mysqli_fetch_assoc($dept_result)) {
                                        echo "<option value='{$row['department_id']}'>{$row['department_name']}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <input type="submit" name="save" class="btn btn-primary" value="Save">
                            <a href="get_publication.php" class="btn btn-default">Cancel</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</body>

</html>
