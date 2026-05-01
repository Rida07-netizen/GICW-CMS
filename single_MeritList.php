<?php include 'main_header.php'; ?>
    <div id="main-content">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                  <!-- post-container -->
                    <div class="post-container">
                    <?php
                            include "config.php";
                            $post_id = $_GET['id'];
                           
                            $sql= "SELECT * FROM 1maritlist 
                            WHERE id = {$post_id}";

                               
                            $result =mysqli_query($conn,$sql) or die("Query Failed.");
                            if(mysqli_num_rows($result) >0){
                                while($row =mysqli_fetch_assoc($result)) { 
                            
                        ?>
                        <div class="post-content single-post">
                            <h3><?php echo $row['bio']; ?></h3>
                            <div class="post-information">
                                <span>
                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                    <?php echo $row['gallery_date']; ?>
                                </span>
                            </div>
                            <img class="single-feature-image" src="admin/gallery-images/<?php echo $row['profile_image']; ?>" alt=""/>
                            <p class="description">   
                            <?php echo $row['bio']; ?>
                               </p>
                        </div>
                        <?php
                                }
                            }else {
                                echo "<h3>NO Result Found.</h3>";
                            }
                            ?>
                    </div>
                    <!-- /post-container -->
                </div>
            </div>
        </div>
    </div>
<?php include 'main_footer.php'; ?>
