<?php include "header.php"; ?>
  <div id="admin-content">
      <div class="container">
          <div class="row">
              <div class="col-md-10">
                  <h1 class="admin-heading"> Intermediate Scheme Of Study </h1>
              </div>
              <div class="col-md-2">
                  <a class="add-new" href="add_intermediate_schemeofstudy.php">add data</a>
              </div>
              <div class="col-md-12">
              <table  class="table table-bordered table-striped">
                            <tbody>
                                <thead>
                                <tr >
                                    <th>department Name</th>
                                    <th>Road Map</th>
                                    <th>Outline</th>
                                    <th>Delete</th>
                                    
                                </tr>
                                   </thead>


                           <?php
                            include "connect.php";
                                
                            $sql = "SELECT * FROM department INNER JOIN schemeofstudy_intermediate ON department.department_id = schemeofstudy_intermediate.department_id ";

                            
                            $result = $conn->query($sql);



                            if ($result->num_rows > 0) {
                            // output data of each row
                                while($row = $result->fetch_assoc()) {   
                                ?>	





                                <tr>
                                    <td><?php echo $row['department_name'];?></td>
                                    
                                    
                                    <td>
                                        <img style="width: 100px; height: 100px;" src="database/pdf/<?php echo $row['roadmap'];?>" title="Upload File">
                                    </td>
                                    
                                    <td>
                                        <img style="width: 100px; height: 100px;" src="database/pdf/<?php echo $row['outline'];?>" title="Upload File">
                                    </td>
                                    
                                    <td>
                                        
                                        <a href="delete_intermediate_schemeofstudy.php?id=<?php echo $row['id'];;?>"> <span class='fa fa-trash-o'></span></a>
                                    </td>
                                    
                                </tr>

                                <?php }


                                    }

                        //$conn->close();

                         ?>

                            </tbody>
                        </table>



              </div>
          </div>
      </div>
  </div>
<?php include "footer.php"; ?>
