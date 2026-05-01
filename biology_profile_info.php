<?php 
include "database/connect.php";
include('main_header.php'); 
?>

<style>
    /* ... (aapka sara CSS yahan rahega) ... */
    .profile-container {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        padding: 40px;
        background: #fdfdfd;
        max-width: 1200px;
        margin: 20px auto;
        box-shadow: 0 0 15px rgba(0,0,0,0.05);
        border-radius: 10px;
    }
    /* Baqi CSS classes bhi include rakhein */
</style>

<?php
// Check if ID is set in URL
if(isset($_GET['id'])) {
    $id1 = mysqli_real_escape_string($con, $_GET['id']);
    $sql = "SELECT * FROM facultyprofiles WHERE id = '$id1'";
    $result = $con->query($sql);

    if($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
?>

<div class="profile-container">
    <div class="profile-left-img">
        <img src="admin/upload/faculty/<?php echo $row['image']; ?>" class="profile-img" alt="<?php echo $row['name']; ?>">
        <div class="stats">
            <p><b>✉ Email:</b> <?php echo $row['email_id']; ?></p>
            <p><b>📞 Phone:</b> <?php echo (!empty($row['phone'])) ? $row['phone'] : 'N/A'; ?></p>
            <p><b>📍 Address:</b> <?php echo (!empty($row['address'])) ? $row['address'] : 'Information not provided'; ?></p>
        </div>
    </div>

    <div class="profile-right-data">
        <h2><?php echo $row['name']; ?></h2>
        <h4 class="designation"><?php echo $row['designation']; ?></h4>
        <p class="education-text"><b>Education:</b> <?php echo $row['last_education']; ?></p>

        <span class="about-heading-simple">Biography</span>
        <p style="text-align: justify; line-height: 1.6;">
            <?php echo nl2br(stripslashes($row['biography'])); ?>
        </p>

        <div class="table-section">
            <h3 class="about-heading-simple">Projects / Publications</h3>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr><th width="10%">SrNo.</th><th>Title</th></tr>
                </thead>
                <tbody>
                <?php
                $sqlPub = "SELECT * FROM facultypublication WHERE faculty_id = '$id1'";
                $resPub = $con->query($sqlPub);
                if ($resPub && $resPub->num_rows > 0) {
                    $n = 1;
                    while ($rowPub = $resPub->fetch_assoc()) {
                        echo "<tr><td>$n</td><td>".stripslashes($rowPub['title'])."</td></tr>";
                        $n++;
                    }
                } else {
                    echo "<tr><td colspan='2' class='text-center'>No publications listed.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
    } else {
        echo "<div class='container text-center' style='padding:100px;'>
                <div class='alert alert-danger'><h3>Faculty Member Not Found.</h3></div>
                <a href='index.php' class='btn btn-primary'>Return to Home</a>
              </div>";
    }
} else {
    echo "<div class='container text-center' style='padding:100px;'>
            <div class='alert alert-warning'><h3>Invalid Faculty ID.</h3></div>
          </div>";
}

include('main_footer.php'); 
?>