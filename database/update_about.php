<?php include('heeader.php');?>

<div id="admin-content">
  <div class="container">
  <div class="row">
    <div class="col-md-12">
        <h1 class="admin-heading">Update  Data</h1>
    </div>
    <div class="col-md-offset-3 col-md-6">
    <?php
        include "connect.php";

        $id=$_GET['id'];
        $sql= "SELECT *
        FROM about_department 
        WHERE about_department.id = {$id}";

        $result =mysqli_query($con,$sql) or die("Query Failed.");
        if(mysqli_num_rows($result) >0){
            while($row =mysqli_fetch_assoc($result)) {
     
    ?>
        <!-- Form for show edit-->
        <form action="save_update_about.php" method="POST" enctype="multipart/form-data" autocomplete="off">
            <div class="form-group">
                <input type="hidden" name="id"  class="form-control" value="<?php echo $row['id']; ?>" placeholder="">
            </div>
            <div class="form-group">
                <label for="exampleInputTile">vision</label>
                <input type="text" name="vision"  class="form-control" id="exampleInputUsername" value="<?php echo $row['vision']; ?>">
            </div>
            <div class="form-group">
                <label for="exampleInputTile">mission</label>
                <input type="text" name="mission"  class="form-control" id="exampleInputUsername" value="<?php echo $row['mission']; ?>">
            </div>
            <div class="form-group">
                <label for="exampleInputTile">introduction</label>
                <input type="text" name="introduction"  class="form-control" id="exampleInputUsername" value="<?php echo $row['introduction']; ?>">
            </div>
            <div class="form-group">
                <label for="">image</label>
                <input type="file" name="new-image">
                <img  src="upload/<?php echo $row['image'] ; ?>" height="150px">
                <input type="hidden" name="oldimage" value="<?php echo $row['image']; ?>">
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
