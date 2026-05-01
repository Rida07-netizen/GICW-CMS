<?php include "header.php"; ?>
<div id="admin-content">
  <div class="container">
  <div class="row">
    <div class="col-md-12">
        <h1 class="admin-heading">Update Gallery</h1>
    </div>
    <div class="col-md-offset-3 col-md-6">
    <?php
        include "config.php";

        $post_id=$_GET['id'];
        $sql= "SELECT * FROM gallery 
        WHERE gallery.id = {$post_id}";

        $result =mysqli_query($conn,$sql) or die("Query Failed.");
        if(mysqli_num_rows($result) >0){
            while($row =mysqli_fetch_assoc($result)) {
     
    ?>
        <!-- Form for show edit-->
        <form action="save-update-gallery.php" method="POST" enctype="multipart/form-data" autocomplete="off">
            <div class="form-group">
                <input type="hidden" name="post_id"  class="form-control" value="<?php echo $row['id']; ?>" placeholder="">
            </div>
            <div class="form-group">
                <label for="exampleInputTile">Title</label>
                <input type="text" name="post_title"  class="form-control" id="exampleInputUsername" value="<?php echo $row['bio']; ?>">
            </div>
           
            <div class="form-group">
                <label for="">Cover Photo</label>
                <input type="file" name="new-cover-image">
                <img  src="upload/<?php echo $row['Cover_photo'] ; ?>" height="150px">
                <input type="hidden" name="old_cover_image" value="<?php echo $row['Cover_photo']; ?>">
            </div>
            <div class="form-group">
                <label for="">Photo 1</label>
                <input type="file" name="new-image1">
                <img  src="upload/<?php echo $row['Photo_1'] ; ?>" height="150px">
                <input type="hidden" name="old_image1" value="<?php echo $row['Photo_1']; ?>">
            </div>
            <div class="form-group">
                <label for="">Photo 2</label>
                <input type="file" name="new-image2">
                <img  src="upload/<?php echo $row['Photo_2'] ; ?>" height="150px">
                <input type="hidden" name="old_image2" value="<?php echo $row['Photo_2']; ?>">
            </div>
            <div class="form-group">
                <label for="">Photo 3</label>
                <input type="file" name="new-image3">
                <img  src="upload/<?php echo $row['Photo_3'] ; ?>" height="150px">
                <input type="hidden" name="old_image3" value="<?php echo $row['Photo_3']; ?>">
            </div>
            <div class="form-group">
                <label for="">Photo 4</label>
                <input type="file" name="new-image4">
                <img  src="upload/<?php echo $row['Photo_4'] ; ?>" height="150px">
                <input type="hidden" name="old_image4" value="<?php echo $row['Photo_4']; ?>">
            </div>
            <div class="form-group">
                <label for="">Photo 5</label>
                <input type="file" name="new-image5">
                <img  src="upload/<?php echo $row['Photo_5'] ; ?>" height="150px">
                <input type="hidden" name="old_image5" value="<?php echo $row['Photo_5']; ?>">
            </div>
            <div class="form-group">
                <label for="">Photo 6</label>
                <input type="file" name="new-image6">
                <img  src="upload/<?php echo $row['Photo_6'] ; ?>" height="150px">
                <input type="hidden" name="old_image6" value="<?php echo $row['Photo_6']; ?>">
            </div>
            <div class="form-group">
                <label for="">Photo 7</label>
                <input type="file" name="new-image7">
                <img  src="upload/<?php echo $row['Photo_7'] ; ?>" height="150px">
                <input type="hidden" name="old_image7" value="<?php echo $row['Photo_7']; ?>">
            </div>
            <input type="submit" name="submit" class="btn btn-primary" value="Update" />
        </form>
        <!-- Form End -->
<?php
            }
        }else {
            echo "Result Not Found.";
        }
?>

      </div>
    </div>
  </div>
</div>
<?php include "footer.php"; ?>
