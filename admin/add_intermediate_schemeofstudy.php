<?php


//$image1 = $image;

include "connect.php";

	if(isset($_POST['submit']))
		
		{

			
            $departmentid=$_POST['department'];
        
			$dir="pdf/";
			$image=$_FILES['file']['name'];
            $image2=$_FILES['roadfile']['name'];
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


				$insert = "INSERT into schemeofstudy_intermediate(department_id,roadmap,outline) VALUES ('$departmentid', '$image2','$image')";

				$result = mysqli_query($con, $insert);

				if(!$result)
				{
					echo "Data Not Inserted";	
				}
				else
				{
					 echo "Records added successfully.";
                    header("location:get_intermediate_schemeofstudy.php");
                exit();
				}

				

		}


 

?>





<!doctype html>
<html lang="en">
    
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie-edge">
     <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
     <!-- Bootstrap -->
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/boot.css">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style type="text/css">
        .wrapper{
            width: 500px;
            margin: 0 auto;
        }
    </style>
    <title>Add Faculty Member</title>
    
    
</head>
        
    
<body>
  <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-header">
                        <h2>Create Record</h2>
                    </div>
                    <p>Please fill this form and submit to add record to the database.</p> 
    
    
  



                    <form id="form1" name="form1" method="post" enctype="multipart/form-data" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                   
                    
                    <div class="form-group">
                        <label>Add Outline</label><br>
                        <label> <input type="file" name="file" id="fileField" required/> </label>

                    </div>
                    <div class="form-group">
                        <label>Add Roadmap</label><br>
                        <label> <input type="file" name="roadfile" id="fileField" required/> </label>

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
                      <input type="submit" name="submit" id="submit" class="btn btn-primary" value="Submit" >
                    <a href="get_intermediate_schemeofstudy.php" class="btn btn-default">Cancel</a>
    
                </form>



                </div>
                            </div>        
                        </div>
                    </div>

</body>
</html>