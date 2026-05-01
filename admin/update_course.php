<?php include('heeader.php');?>
<?php       
include("connect.php");
$id=$_GET['id'];

$sql= "SELECT *
        FROM  facultycourses 
        WHERE id = {$id}";
        

        $result =mysqli_query($con,$sql) or die("Query Failed.");
        $row =mysqli_fetch_assoc($result);

        $id=$row['id'];
        $type= $row['type'];
        $title= $row['title'];
        $university= $row['university'];
        $semester= $row['semester'];

       
?> 

<div id="admin-content">
  <div class="container">
  <div class="row">
    <div class="col-md-12">
        <h1 class="admin-heading">Update  Data</h1>
    </div>
    <div class="col-md-offset-3 col-md-6">


  <form action="save_update_course.php" method="post" enctype="multipart/form-data"  />
     <table >
        
            <div class="form-group">
                <input type="hidden" name="id"  class="form-control" value="<?php echo $row['id']; ?>" placeholder="">
            </div>
            
            <div class="form-group">
                <label>Type</label><br>
                <textarea type="text" name="type"  class="form-control" id="exampleInputUsername" cols="50" ><?php echo $row['type']; ?></textarea>
                
            </div>
            <div class="form-group">
                <label>Title</label><br>
                <textarea type="text" name="title"  class="form-control" id="exampleInputUsername" cols="50"><?php echo $row['title']; ?></textarea>
                
            </div>
            <div class="form-group">
                <label>University</label><br>
                <textarea type="text" name="university"  class="form-control" id="exampleInputUsername" cols="50"><?php echo $row['university']; ?></textarea>
                
            </div>
            <div class="form-group">
                <label>Semester</label><br>
                <textarea type="text" name="semester"  class="form-control" id="exampleInputUsername" cols="50"><?php echo $row['semester']; ?></textarea>
                
            </div>
         <br>
        <tr align="center">
             <td colspan="2"><input type="submit" class="btn btn-primary" name="update" value="Update Account"/>
                 
            </td>
             
        </tr> 
     </table>
   </form>

      </div>
    </div>
</div>
</div>

<?php include "footer.php"; ?>










