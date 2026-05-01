<?php include 'main_header.php'; ?>

<style>
div.gallery {
  margin: 5px;
  border: 1px solid #ccc;
  float: left;
  width: 180px;
}

div.gallery:hover {
  border: 1px solid #777;
}

div.gallery img {
  width: 100%;
  height: auto;
}

div.desc {
  padding: 15px;
  text-align: center;
}
</style>

<?php
                            include "config.php";
                            $limit = 9;

                            if(isset ($_GET['page'])){
                                $page = $_GET['page'];
                            }else{
                                $page = 1;
                            }

                            $offset = ($page - 1)* $limit;

                            $sql= "SELECT * FROM gallery
                            ORDER BY id DESC LIMIT {$offset},{$limit}";

                               
                            $result =mysqli_query($conn,$sql) or die("Query Failed.");
                            if(mysqli_num_rows($result) >0){
                                while($row =mysqli_fetch_assoc($result)) { 
                            
                        ?>

<div class="gallery">
  <a href="single_gallery.php?id=<?php echo $row['id']; ?>">
    <img src="admin/gallery-images/<?php echo $row['profile_image']; ?>" alt=""/>
  </a>

  <div class="desc">
    <span>
       <i class="fa fa-calendar" aria-hidden="true"></i>
       <?php echo $row['gallery_date']; ?>
    </span>
   <p class="description">
     <?php echo ($row['bio']); ?>
    </p>
    </div>
</div>

<?php
                                }
                            }else {
                                echo "<h3>NO Result Found.</h3>";
                            }
                        
                
                        $sql1 ="SELECT * FROM gallery";
                        $result1 = mysqli_query($conn, $sql1) or die("Query Failed.");

                        if(mysqli_num_rows($result1)>0){
                            $total_records = mysqli_num_rows($result1);
                        
                            $total_page = ceil($total_records/$limit);
                        
                            echo " <ul class='pagination admin-pagination'>";
                            if($page > 1){
                                echo '<li><a href="gallery.php?page='.($page - 1).'">Prev</a></li>';
                            }

                            for($i =1; $i<= $total_page; $i++){
                                if($i==$page){
                                    $active="active";
                                }else{
                                    $active="";
                                }
                            
                            echo '<li class="'.$active.'"><a href="gallery.php?page='.$i.'">'.$i.'</a></li>';
                            }
                            if($total_page > $page){
                                echo '<li><a href="gallery.php?page='.($page + 1).'">Next</a></li>';
                            }
                            echo '</ul>';
                        }
                       ?>

<?php include 'footer.php'; ?>

