<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Update Scheme of Study</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">
                <?php
                include "config.php";

                $post_id = $_GET['id'];
                $sql = "SELECT * FROM dept_schemeofstudy 
                WHERE dept_schemeofstudy.id = {$post_id}";

                $result = mysqli_query($conn, $sql) or die("Query Failed,,.");
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {

                ?>
                        <!-- Form for show edit-->
                        <form action="save-update_dept_schemeofstudy.php" method="POST" enctype="multipart/form-data" autocomplete="off">
                            <div class="form-group">
                                <label>Department:</label>
                                <select name="department" class="form-control">
                                    <option disable> Select Department</option>
                                    <?php
                                    include "connect.php";

                                    $sql = "SELECT * FROM department";
                                    $result = mysqli_query($con, $sql) or die("Query Failed.");

                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<option value='{$row['department_id']}'>{$row['department_name']}</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Road Map</label>
                                <input type="file" name="fileToUpload" required>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Outline</label>
                                <input type="file" name="fileToUpload1" required>
                            </div>
                            <input type="submit" name="submit" class="btn btn-primary" value="Save" required />
                        </form>

                        <!-- Form End -->
                <?php
                    }
                } else {
                    echo "Result Not Found.";
                }
                ?>

            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>