<?php include('main_header.php'); ?>
<link rel="stylesheet" href="main_css/faculty.css">

<div class="container">
    <h2 class="about-heading">Department of Chemistry</h2>

    <div class="row">

    <?php
    include "database/connect.php";

    // Show only active faculty
    $sql = "SELECT * FROM facultyprofiles 
            WHERE department_id = 11 
            AND status = 1";

    $result = $con->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
    ?>

        <div class="faculty-card">
            <a href="chemistry_profile_info.php?id=<?php echo $row['id']; ?>">
                <img src="admin/upload/faculty/<?php echo $row['image']; ?>" class="faculty-img">
            </a>

            <div class="faculty-info">
                <h3><?php echo $row['name']; ?></h3>
                <p class="designation"><?php echo $row['designation']; ?></p>
            </div>
        </div>

    <?php
        }
    } else {
        echo "<p>No faculty found.</p>";
    }
    ?>

    </div>
</div>

<?php include('main_footer.php'); ?>