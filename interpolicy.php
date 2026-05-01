<?php
include 'main_header.php';
echo '<link rel="stylesheet" type="text/css" href="main_css\ammara_style.css">';
 ?>
 <!----------------------------------------contents------------------------------------------->
<br><br>
<div class="container"><h2 class="about-heading" >ADMISSION NOTICES</h2></div>
<div class="container">
    <div class="table">
      <thead><div class="card-header">
        <tr>
        <th>ADMISSION IN INTERMEDIATE</th>
        </tr>
        </div>
    </thead>
    <tbody>
        <tr>
 <td class="paragraph"><br>                      
                      <?php
                include "config.php";

               
                $sql= "SELECT * FROM `admission-policy`";

                $result =mysqli_query($conn,$sql) or die("Query Failed.");
                if(mysqli_num_rows($result) >0){
                    while($row =mysqli_fetch_assoc($result)) {            
                ?>
               <?php echo $row['INTERMEDIATE_desc'];?>
       <?php
                    }
                  }
                  ?></td>
</tr>
</tbody>
<tfoot>

        <tr>
            <td><br><br><img src="http://pu.edu.pk/images/back.png"  width="11px">&nbsp;<a href="Admission.php">Back to page.</a></td>
        </tr>
</tfoot>
</div>
</div>



<!---------------------------footer------------------------------------>
<?php
include 'main_footer.php'; ?>