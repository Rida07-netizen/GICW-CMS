<?php
include('../main_header.php');   // header
include 'config.php';           // DB connection
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header text-white text-center" style="background-color:#000033;">
            <h3>Add Graduation Scheme Of Study</h3>
        </div>

        <div class="card-body">
            <p>Please fill this form to add a new graduation scheme of study.</p>

            <!-- Form action points to save page -->
            <form action="save_graduation_schemeofstudy.php" 
                  method="POST" 
                  enctype="multipart/form-data">

                

                <!-- Roadmap PDF -->
                <div class="mb-3">
                    <label class="form-label"><b>Add Road Map (PDF)</b></label>
                    <input type="file" name="roadmap" class="form-control" accept=".pdf" required>
                </div>

                <!-- Department dropdown from DB -->
                <div class="mb-3">
                    <label class="form-label"><b>Department</b></label>
                    <select name="department_id" class="form-select" required>
                        <option value="">Select Department</option>

                        <?php
                        $dept_sql = "SELECT department_id, department_name FROM department ORDER BY department_name ASC";
                        $dept_result = mysqli_query($conn, $dept_sql);

                        if(mysqli_num_rows($dept_result) > 0){
                            while($dept = mysqli_fetch_assoc($dept_result)){
                                echo "<option value='{$dept['department_id']}'>
                                        {$dept['department_name']}
                                      </option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <!-- Submit button -->
                <div class="text-center mt-4">
                    <button type="submit" name="save" class="btn text-white" style="background-color:#000033;">
                        Save Record
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include('../footer.php'); ?>
