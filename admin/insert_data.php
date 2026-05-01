<?php
 
if(isset($_POST['save']))
{
    include "connect.php";

    $vision=mysqli_real_escape_string($con,$_POST['vision']);
    $mission=mysqli_real_escape_string($con,$_POST['mission']);
    $introduction=mysqli_real_escape_string($con,$_POST['introduction']);
    $department=mysqli_real_escape_string($con,$_POST['department']);
    
    
			$dir="upload/";
			$image=$_FILES['file']['name'];
			$temp_name=$_FILES['file']['tmp_name'];

			if($image!="")
			{
				if(file_exists($dir.$image))
				{
					$image= time().'_'.$image;
				}

				$fdir= $dir.$image;
				move_uploaded_file($temp_name, $fdir);
			}
			else
			{
				echo "if not working";
			}

    
 if($vision!="" && $mission!="" && $introduction!="" && $department!="")
    {    

        $sql = "INSERT INTO about_department (department_id,vision, mission, introduction,image) VALUES ('$department','$vision', '$mission', '$introduction','$image')";
        if(mysqli_query($con,$sql))
        {
            echo "Records added successfully.";
            header("location: about_insert_data.php");
                        exit();

        } 
        else
        {
                echo "ERROR: Could not able to execute $sql. " . mysqli_error($con);
        }

    }
    else
	{
		echo "All Fields are Required";
	}
}

 ?>

 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Record</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style type="text/css">
        .wrapper{
            width: 500px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-header">
                        <h2>Create Record</h2>
                    </div>
                    <p>Please fill this form and submit to add employee record to the database.</p>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Vision</label>
                            <textarea type="text" name="vision" class="form-control"></textarea>
                            
                        </div>
                        <div class="form-group">
                            <label>mission</label>
                            <textarea type="text" name="mission" class="form-control"></textarea>
                            
                        </div>
                        <div class="form-group">
                            <label>introduction</label>
                            <textarea type="text" name="introduction" class="form-control"></textarea>
                            
                        </div>
                        <div class="form-group">
                        <label>Add Image</label><br>
                        <label> <input type="file" name="file" id="fileField" required/> </label>

                        </div>
                         <div class="form-group">
                          <label >Department:</label>
                          <select name="department" class="form-control">
                              <option disable> Select Department</option>
                              <?php
                                    include "connect.php";
                                                                        
                                    $sql = "SELECT * FROM department";
                                    $result= mysqli_query($con,$sql) or die("Query Failed.");

                                    if(mysqli_num_rows($result) >0){
                                        while($row = mysqli_fetch_assoc($result)){
                                            echo "<option value='{$row['department_id']}'>{$row['department_name']}</option>";
                                        }
                                    }
                              ?>
                          </select>
                      </div>
                        
                        
                        
                        
                        
                        <input type="submit" name="save" id="submit" class="btn btn-primary" value="Submit">
                        <a href="about_insert_data.php" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>