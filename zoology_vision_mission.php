<?php include('main_header.php');?>
 
<link rel="stylesheet" href="main_css/sumara-css.css" />
<link rel="stylesheet" href="main_css\ammara_style.css">
<br>
  
  <div class="container-fluid ">
	<div class="row">
		<div class=" col-sm-3 ">
	<div class="abtlink" id="abtlink">
		<h6 class="about-heading">Faculty of Sciences</h6>
	<div class="list-group">
  <a href="dept_zoology.php" class="list-group-item list-group-item-action list" >Introduction</a>
  <!-- <a href="zoology_vision_mission.php"  style="background-color: rgb(2, 17, 59);" class="list-group-item list-group-item-action active list"> Vision & Mission</a> -->
  <a href="zoology_scheme_of_study.php" class="list-group-item list-group-item-action list">Scheme of studies</a>
  <a href="Admission.php" class="list-group-item list-group-item-action list">Admission</a>
       
  <a href="zoology_faculty_profile.php" class="list-group-item list-group-item-action list">Faculty Profiles</a>
</div>
</div>
  </div>
  
	<div class="col-sm-9">
	<div class="abtdetail" id="abtdetail">
    <h2 class="about-heading" >VISION & MISSION</h2>
  
    <p class="paragraph " > 
     
       <?php
                                  require 'database/connect.php';

                                  $query = "SELECT * FROM about_department WHERE department_id=5";
                                  $query_run=mysqli_query($con,$query);

                            if( mysqli_num_rows($query_run) > 0)
                            {
                                  foreach($query_run as $row)
                                  {
                                      ?>
                                      <h3 class="about-heading-simple">Vision</h3><hr>
                                      <p class="paragraph blockquote" style="text-align: justify;"><?php echo $row['vision']; ?></p>
                                      <h3 class="about-heading-simple">Mission</h3><hr>
                                      <p class="paragraph blockquote" style="text-align: justify;"> <?php echo $row['mission']; ?></p>

                                 <?php
                                  }
                            }
                            else
                            {
                                echo "No Record Found";
                            }
                    ?> 
			
    
      </p> <br>

      
     
          

     
</div>
</div>
</div>

</div>

<?php include('main_footer.php');?>