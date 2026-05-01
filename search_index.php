<?php include 'main_header.php'; ?>
    <div id="main-content">
      <div class="container">
        <div class="row">
            <div class="col">
                <!-- post-container -->
                <div class="post-container">
                     <!-- post-container -->
            <div class="post-container">
                <?php

                include "config.php";
                if(isset ($_GET['search'])){
                    $search_term = mysqli_real_escape_string($conn, $_GET['search']);
                }
                ?>
                  <h2 class="page-heading">Search : <?php echo $search_term;  ?></h2>
                  <?php
                         
                        
                         $sql= "SELECT principalmsg.id, principalmsg.Principal_Name, principalmsg.Principal_msg FROM principalmsg 
                        
                         WHERE principalmsg.Principal_Name LIKE '%{$search_term }%' OR principalmsg.Principal_msg LIKE '%{$search_term }%'
                         ORDER BY principalmsg.id DESC ";

                            
                         $result =mysqli_query($conn,$sql) or die("Query Failed.");
                         if(mysqli_num_rows($result) >0){
                             while($row =mysqli_fetch_assoc($result)) { 
                         
                     ?>

                     <div class="post-content">
                         <div class="row">
                         <div class="msg">   
              <h3  class="text-uppercase font-weight-bold border-bottom-up about-heading "
               style="
  font-size: 20px;
  letter-spacing: 0.1em;
  margin-bottom: 30px;
  padding-bottom: 5px;
  text-transform: uppercase;
  display: inline-block;
  font-weight: bold;
  font-family: sans-serif;
  border-bottom-style: solid;
  border-bottom-color: rgb(2, 17, 59);
  border-width: thick;
  margin-top: 0;"><strong>principal message</strong></h3>
              <p class="description">
              
            
                  <?php
                include "config.php";

               
                $sql= "SELECT * FROM principalmsg";

                $result =mysqli_query($conn,$sql) or die("Query Failed.");
                if(mysqli_num_rows($result) >0){
                    while($row =mysqli_fetch_assoc($result)) {            
                ?>
               <?php echo substr($row['Principal_msg'],0,610) . "..."; ?>
       <?php
                    }
                  }
                  ?>
              </p>
              <a href="PrincipalMessage.php" >
              <button type="button" class="btn btn-info">Read More</button></a>
        </div>
          
                         </div>
                     </div>
                         <?php 
                             }
                         }else {
                             echo "<h3>NO Result Found.</h3>";
                         }
                     
                    ?>
             </div>

                                   </div><!-- /post-container -->
            </div>
        </div>
      </div>
    </div>
<?php include 'main_footer.php'; ?>
