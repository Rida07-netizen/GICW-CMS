<?php include "header.php"; ?>
<div id="admin-content">
  <div class="container">
  <div class="row">
    <div class="col-md-12">
        <h1 class="admin-heading">Update Merit List</h1>
    </div>
    <div class="col-md-offset-3 col-md-6">
    <?php
        include "config.php";

        $marit_id=$_GET['id'];
        $sql= "SELECT maritlist.Marit_id, maritlist.title,  maritlist.MaritList_file,
        maritlist_category.MaritList_Category_name, maritlist.category  FROM maritlist 
        LEFT JOIN maritlist_category ON maritlist.category = maritlist_category.MaritLis_category_id
        LEFT JOIN user ON maritlist.author =user.user_id
        WHERE maritlist.Marit_id = {$marit_id}";

        $result =mysqli_query($conn,$sql) or die("Query Failed.");
        if(mysqli_num_rows($result) >0){
            while($row =mysqli_fetch_assoc($result)) {
     
    ?>
        <!-- Form for show edit-->
        <form action="save-update-maritlist.php" method="POST" enctype="multipart/form-data" autocomplete="off">
            <div class="form-group">
                <input type="hidden" name="post_id"  class="form-control" value="<?php echo $row['Marit_id']; ?>" placeholder="">
            </div>
            <div class="form-group">
                <label for="exampleInputTile">Title</label>
                <input type="text" name="post_title"  class="form-control" id="exampleInputUsername" value="<?php echo $row['title']; ?>">
            </div>
            <!-- <div class="form-group">
                <label for="exampleInputPassword1"> Description</label>
                <textarea name="postdesc" class="form-control"  required rows="5">
                <?php echo $row['description']; ?>    
                </textarea>
            </div> -->
            <div class="form-group">
                <label for="exampleInputCategory">Category</label>
                <select class="form-control" name="category">
                <option disable> Select Category</option>
                              <?php
                                    include "config.php";
                                                                        
                                    $sql1 = "SELECT * FROM maritlist_category";
                                    $result1= mysqli_query($conn,$sql1) or die("Query Failed.");

                                    if(mysqli_num_rows($result1) >0){
                                        while($row1 = mysqli_fetch_assoc($result1)){
                                           if($row['category'] == $row1['MaritLis_category_id']){
                                               $selected = "selected";
                                           }else {
                                               {
                                               $selected = "";
                                               }
                                           }
                                            echo "<option {$selected} value='{$row1['MaritLis_category_id']}'>{$row1['MaritList_Category_name']}</option>";
                                        }
                                    }
                              ?>
                </select>
            </div>
            <div class="form-group">
                <label for="">Marit List</label>
                <input type="file" name="new-image">
                <img  src="upload/<?php echo $row['MaritList_file'] ; ?>" height="150px">
                <input type="hidden" name="old_image" value="<?php echo $row['MaritList_file']; ?>">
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
