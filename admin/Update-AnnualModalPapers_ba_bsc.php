<?php include "header.php"; ?>
<div id="admin-content">
  <div class="container">
  <div class="row">
    <div class="col-md-12">
        <h1 class="admin-heading">Update Annual Modal Paper B.A/B.Sc</h1>
    </div>
    <div class="col-md-offset-3 col-md-6">
    <?php
        include "config.php";

        $marit_id=$_GET['id'];
        $sql= "SELECT *
        FROM AnnualModalPapers_ba_bsc 
        WHERE AnnualModalPapers_ba_bsc.id = {$marit_id}";

        $result =mysqli_query($conn,$sql) or die("Query Failed.");
        if(mysqli_num_rows($result) >0){
            while($row =mysqli_fetch_assoc($result)) {
     
    ?>
        <!-- Form for show edit-->
        <form action="save-update-AnnualModalPapers_ba_bsc.php" method="POST" enctype="multipart/form-data" autocomplete="off">
            <div class="form-group">
                <input type="hidden" name="post_id"  class="form-control" value="<?php echo $row['id']; ?>" placeholder="">
            </div>
            <div class="form-group">
                <label for="exampleInputTile">Title</label>
                <input type="text" name="post_title"  class="form-control" id="exampleInputUsername" value="<?php echo $row['Title']; ?>">
            </div>
            <div class="form-group">
                <label for="">SchemeOfStudy</label>
                <input type="file" name="new-image">
                <img  src="upload/<?php echo $row['AnnualModalPapers_ba_bsc_file'] ; ?>" height="150px">
                <input type="hidden" name="oldimage" value="<?php echo $row['AnnualModalPapers_ba_bsc_file']; ?>">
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
