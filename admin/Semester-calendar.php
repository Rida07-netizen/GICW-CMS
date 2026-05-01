<?php include "header.php"; ?>
<div id="admin-content">
      <div class="container">
          <div class="row">
              <div class="col-md-12">
                  <h1 class="admin-heading">Semester Calendar</h1>
              </div>
              <div class="col-md-offset-3 col-md-6">
              <?php
                include "config.php";

               
                $sql= "SELECT * FROM semester_calendar";

                $result =mysqli_query($conn,$sql) or die("Query Failed.");
                if(mysqli_num_rows($result) >0){
                    while($row =mysqli_fetch_assoc($result)) {            
                ?>

        <!-- form -->
        <form action="save-semester-calendar.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
                <label for="website_name">Spring calendar title</label>
                <input type="text"  name="website_name1" value="<?php echo $row['spring_calendar_title']; ?>" class="form-control" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label for="logo" >Spring calendar image</label>
                <input type="file" name="logo1" >
                <img src="images/<?php echo $row['spring_cal_img']; ?>">
                <input type="hidden" name="old_logo1" value="<?php echo $row['spring_cal_img']; ?>">
            </div>
            <div class="form-group">
                <label for="website_name">Fall calendar title</label>
                <input type="text"  name="website_name2" value="<?php echo $row['fall_calendar_title']; ?>" class="form-control" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label for="logo" >Fall calendar image</label>
                <input type="file" name="logo2" >
                <img src="images/<?php echo $row['fall_cal_img']; ?>">
                <input type="hidden" name="old_logo2" value="<?php echo $row['fall_cal_img']; ?>">
            </div>
           
            <input type="submit" name="submit" class="btn btn-primary" value="submit">
        </form>
        <!-- /form -->
        <?php
                    }
                }
        ?>
        </div>
        </div>
    </div>
</div> 
<?php include "footer.php"; ?>
