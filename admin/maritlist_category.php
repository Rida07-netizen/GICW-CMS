<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">All Marit List Categories</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-maritlist-category.php">add Marit list category</a>
            </div>
            <div class="col-md-12">
            <?php
                include "config.php";
                $limit = 5;

                if(isset ($_GET['page'])){
                    $page = $_GET['page'];
                }else{
                    $page = 1;
                }

                $offset = ($page - 1)* $limit;

                $sql= "SELECT * FROM maritlist_category ORDER BY MaritLis_category_id DESC LIMIT {$offset},{$limit}";
                $result =mysqli_query($conn,$sql) or die("Query Failed.");
                if(mysqli_num_rows($result) >0){
                

              ?>
                <table class="content-table">
                    <thead>
                        <th>S.No.</th>
                        <th>Category Name</th>
                        <!-- <th>Post</th> -->
                        <th>Edit</th>
                        <th>Delete</th>
                    </thead>
                    <tbody>
                    <?php while($row =mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td class='id'><?php echo $row['MaritLis_category_id']; ?></td>
                            <td><?php echo $row['MaritList_Category_name']; ?></td>

                            <td class='edit'><a href='Update-MaritList-category.php?id=<?php echo $row["MaritLis_category_id"]; ?> '><i class='fa fa-edit'></i></a></td>
                            <td class='delete'><a href='delete-maritlist_category.php?id=<?php echo $row["MaritLis_category_id"]; ?>'><i class='fa fa-trash-o'></i></a></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php }
                 $sql1 ="SELECT * FROM maritlist_category";
                 $result1 = mysqli_query($conn, $sql1) or die("Query Failed.");
 
                 if(mysqli_num_rows($result1)>0){
                     $total_records = mysqli_num_rows($result1);
                    
                     $total_page = ceil($total_records/$limit);
                    
                     echo " <ul class='pagination admin-pagination'>";
                     if($page > 1){
                         echo '<li><a href="maritlist_category.php?page='.($page - 1).'">Prev</a></li>';
                     }
 
                     for($i =1; $i<= $total_page; $i++){
                         if($i==$page){
                             $active="active";
                         }else{
                             $active="";
                         }
                     
                       echo '<li class="'.$active.'"><a href="maritlist_category.php?page='.$i.'">'.$i.'</a></li>';
                     }
                     if($total_page > $page){
                         echo '<li><a href="maritlist_category.php?page='.($page + 1).'">Next</a></li>';
                     }
                     echo '</ul>';
                 }
  ?>
                  
                
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
