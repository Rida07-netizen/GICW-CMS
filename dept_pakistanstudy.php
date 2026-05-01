<?php include('main_header.php');?>
<link rel="stylesheet" href="main_css/sumara-css.css" />

<!---------------------- Body -------------------------->
    <br>
<div class="container-fluid">
	<div class="row content-margin">
		<div class=" col-sm-3 ">
	<div class="abtlink" id="abtlink">
		<h6 class="about-heading">Faculty of Art & social sciences </h6>
	<div class="list-group">
  <a href="dept_pakistanstudy.php" style="background-color: rgb(2, 17, 59);" class="list-group-item list-group-item-action active list" >Introduction</a>
  <!-- <a href="pakistanstudy_vision_mission.php" class="list-group-item list-group-item-action list" > Vision & Mission</a> -->
  <a href="pakistanstudy_scheme_of_study.php" class="list-group-item list-group-item-action list">Scheme of studies</a>
  <a href="Admission.php" class="list-group-item list-group-item-action list">Admission</a>
       
  <a href="pakistanstudy_faculty_profile.php" class="list-group-item list-group-item-action list">Faculty Profiles</a>
</div>
</div>
  </div>
  
	<div class="col-sm-9">
	<div class="abtdetail" id="abtdetail">
    <br>
    <h2 class="about-heading" >Department Of Pakistan Study</h2>
  
    <p class="paragraph">
        

      
        <?php
                                  require 'database/connect.php';

                                  $query = "SELECT * FROM about_department WHERE department_id=15";
                                  $query_run=mysqli_query($con,$query);

                            if( mysqli_num_rows($query_run) > 0)
                            {
                                  foreach($query_run as $row)
                                  {
                                      ?>
                                                
                                     <img id="principal"  src="admin/upload/<?php echo $row['image'];?>" width="100%" >           
                                   <p class="paragraph" style="text-align: justify;"> <?php echo $row['introduction']; ?></p>

                                 <?php
                                  }
                            }
                            else
                            {
                                echo "No Record Found";
                            }
                    ?> 
			
    
      </p> 

      
     
          

     
</div>
</div>
</div>

</div>

<!-- footer -->
<?php include('main_footer.php');?>