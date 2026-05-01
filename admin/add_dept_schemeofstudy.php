<?php include "header.php";
?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Add New</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">
                <!-- Form -->
                <form action="save_dept_schemeofstudy.php" method="POST" enctype="multipart/form-data">
                    <!-- <div class="form-group">
                          <label for="post_title">Title</label>
                          <input type="text" name="post_title" class="form-control" autocomplete="off" required>
                      </div> -->
                    <!-- <div class="form-group">
                          <label for="exampleInputPassword1"> Description</label>
                          <textarea name="postdesc" class="form-control" rows="5"  required></textarea>
                      </div> -->
                    <!-- <div class="form-group">
                        <label for="exampleInputPassword1">Department Name</label>
                        <select name="category" class="form-control">
                            <option disable> Select Category</option>
                            <?php
                            include "config.php";

                            $sql = "SELECT * FROM category";
                            $result = mysqli_query($conn, $sql) or die("Query Failed.");

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<option value='{$row['category_id']}'>{$row['category_name']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div> -->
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
                <!--/Form -->
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>