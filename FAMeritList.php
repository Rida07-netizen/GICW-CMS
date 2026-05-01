<?php
include 'main_header.php'; 
echo '<link rel="stylesheet" type="text/css" href="main_css\ammara_style.css">';
?>
<!------------------------------------content---------------------------------->
<br>


<div class="container"><h2 class="about-heading" >MERIT LISTS</h2></div>
<div class="container">

      <div class="card-header about-heading-simple title_bar text-white">
      <section class="about-heading-simple" style="text-align:center;">F.A MERIT LIST</section>
  </div>
  <table class="table table-bordered">
  
<?php
                            include "config.php";
                           
                            $sql= "SELECT maritlist.marit_id, maritlist.title,
                            maritlist_category.maritlist_category_name, maritlist.category, maritlist.MaritList_file FROM maritlist 
                            LEFT JOIN maritlist_category ON maritlist.category = maritlist_category.MaritLis_category_id
                            -- LEFT JOIN user ON maritlist.author =user.user_id
                            WHERE maritlist.title='F.A'
                            ORDER BY maritlist_category.maritlist_category_name ";

                               
                            $result =mysqli_query($conn,$sql) or die("Query Failed.");
                            if(mysqli_num_rows($result) >0){
                                while($row =mysqli_fetch_assoc($result)) { 
                            
                        ?>
    </table>
  
    <div class="border" style="width:30%; float:left; text-align:center; "> <?php echo $row['title']; ?></div>
    <div class="border" style="width:40%; float:left; text-align:center; "> <?php echo $row['maritlist_category_name']; ?></div>
   <div class="border" style="width:30%;float:right; text-align:center;"><a  href="admin/upload/<?php echo $row['MaritList_file']; ?>" target="_blank" alt="" >Download</a></div>
   
    

    <?php
                                }
                            }else {
                                echo "<h3>NO Result Found.</h3>";
                            }
                        
                
                       ?>

<br>
<br>
    <div class="glyphicon glyphicon-arrow-left" >
    <a href="MeritListMain.php"> Back</a>
    </div>
</div>
</div>


   
<!---------------------------------- Footer---------------------------------->
<?php
include 'main_footer.php'; ?>