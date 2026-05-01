<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Admission Policy</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">
            <?php
                include "config.php";

                // Fetch current admission policy
                $sql = "SELECT * FROM `admission-policy` LIMIT 1";
                $result = mysqli_query($conn, $sql) or die("Query Failed.");

                if(mysqli_num_rows($result) > 0){
                    $row = mysqli_fetch_assoc($result);
            ?>

            <!-- Admission Policy Form -->
            <form action="save-admission-policy.php" method="POST">
                <div class="form-group">
                    <label for="INTERMEDIATE">Policy for INTERMEDIATE</label>
                    <input type="text" name="INTERMEDIATE" placeholder="Like 'Admission Policy 2026'" 
                           value="<?php echo $row['INTERMEDIATE_Year']; ?>" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="INTERMEDIATE_desc">Description for INTERMEDIATE</label>
                    <textarea name="INTERMEDIATE_desc" class="form-control" rows="5" required><?php echo $row['INTERMEDIATE_desc']; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="GRADUATION">Policy for GRADUATION</label>
                    <input type="text" name="GRADUATION" placeholder="Like 'Admission Policy 2026'" 
                           value="<?php echo $row['GRADUATION_year']; ?>" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="GRADUATION_desc">Description for GRADUATION</label>
                    <textarea name="GRADUATION_desc" class="form-control" rows="5" required><?php echo $row['GRADUATION_desc']; ?></textarea>
                </div>
                <input type="submit" name="submit" class="btn btn-primary" value="Save Policy">
            </form>
            <!-- /Form -->

            <?php
                } else {
                    echo "<p>No admission policy found. Please add one first.</p>";
                }
            ?>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
