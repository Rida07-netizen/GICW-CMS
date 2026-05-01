<?php include('main_header.php'); ?>
<link rel="stylesheet" href="main_css/sumara-css.css" />
<br>

<div class="container-fluid imgset"> 
    <center><h2 class="about-heading">Department of Computer Science</h2></center>
    <div class="row">

        <?php
        include "database/connect.php";

        // Show only active faculty for Computer Science (department_id = 3)
        $sql = "SELECT * FROM facultyprofiles 
                WHERE department_id = 3 
                AND status = 1"; // Only show active faculty
        $result = $con->query($sql);

        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {   
        ?>

                <div style="padding:20px; background-color:#fff;">
                    <a href="computerscience_profile_info.php?id=<?php echo $row['id']; ?>" target="_blank">
                        <img src="admin/upload/faculty/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    </a>
                    <div style="padding-top:30px;">    
                        <h5 class="bold"><?php echo $row['name']; ?></h5>  
                        <h5 class="bold"><small><?php echo $row['designation']; ?></small></h5> 
                    </div>
                </div>

        <?php
            }
        } else {
            echo "<p>No active faculty found.</p>";
        }
        ?>

    </div>
</div>

<?php include('main_footer.php'); ?>
