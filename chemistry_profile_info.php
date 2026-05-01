<?php include('main_header.php'); ?>

<style>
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

    /* Image and Contact Sidebar */
    .profile-left-img {
        flex: 1;
        min-width: 250px;
        text-align: center;
    }

    /* Professional Details Content */
    .profile-right-data {
        flex: 2;
        min-width: 300px;
    }

    .profile-img {
        width: 100%;
        max-width: 350px;
        border-radius: 10px;
        border: 5px solid #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }

    .designation {
        color: #007bff;
        margin-bottom: 5px;
        font-weight: bold;
        text-transform: capitalize;
    }

    .education-text {
        font-size: 1.1rem;
        color: #555;
        margin-bottom: 20px;
    }

    .about-heading-simple {
        display: block;
        font-weight: bold;
        font-size: 1.5rem;
        margin-top: 25px;
        border-bottom: 2px solid #02113b;
        color: #02113b;
        padding-bottom: 5px;
        margin-bottom: 15px;
    }

    .stats {
        background: #f8f9fa;
        padding: 20px; /* Padding thodi barha di */
        border-radius: 8px;
        border-left: 6px solid #02113b; /* Border thora thick kiya */
        text-align: left;
        margin-top: 15px;
    }

    .stats p { 
        margin-bottom: 12px; 
        font-size: 1.1rem; /* Font size barha diya (pehle 0.95 tha) */
        color: #333; /* Rang thora dark kiya */
        line-height: 1.5; /* Lines ke darmiyan gap */
    }

    .stats b {
        font-size: 1.15rem; /* Icons/Labels ka size mazeed barha diya */
        color: #02113b;
    }
    .table-section {
        margin-top: 30px;
    }

    .table thead th {
        background-color: #02113b;
        color: white;
        border: none;
    }
</style>

<?php
include "database/connect.php";

// Sanitize the ID from URL
$id1 = mysqli_real_escape_string($con, $_GET['id']);

// Fetch main profile with error handling
$sql = "SELECT * FROM facultyprofiles WHERE id = '$id1'";
$result = $con->query($sql);

if($result && $result->num_rows > 0){
    $row = $result->fetch_assoc();
?>

<div class="profile-container">

    <div class="profile-left-img">
        <img src="admin/upload/faculty/<?php echo $row['image']; ?>" class="profile-img" alt="<?php echo $row['name']; ?>">
        
        <div class="stats">
            <p><b>✉ Email:</b><?php echo $row['email_id']; ?></p>
            <p><b>📞 Phone:</b> <?php echo (!empty($row['phone'])) ? $row['phone'] : 'N/A'; ?></p>
            <p><b>📠 Fax:</b> <?php echo (!empty($row['fax'])) ? $row['fax'] : 'N/A'; ?></p>
            <p><b>📍 Address:</b><?php echo (!empty($row['address'])) ? $row['address'] : 'Information not provided'; ?></p>
        </div>
    </div>

    <div class="profile-right-data">
        <h2><?php echo $row['name']; ?></h2>
        <h4 class="designation"><?php echo $row['designation']; ?></h4>
        <p class="education-text"><b>Education:</b> <?php echo $row['last_education']; ?></p>

        <span class="about-heading-simple">Biography</span>
        <p style="text-align: justify; line-height: 1.6;">
            <?php 
                // Using stripslashes to remove unwanted escape characters from the biography
                echo nl2br(stripslashes($row['biography'])); 
            ?>
        </p>

        <div class="table-section">
            <h3 class="about-heading-simple">Projects / Publications</h3>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="10%">SrNo.</th>
                        <th>Title</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sqlPub = "SELECT * FROM facultypublication WHERE faculty_id = '$id1'";
                $resPub = $con->query($sqlPub);
                if ($resPub && $resPub->num_rows > 0) {
                    $n = 1;
                    while ($rowPub = $resPub->fetch_assoc()) {
                        echo "<tr>
                                <td>$n</td>
                                <td>".stripslashes($rowPub['title'])."</td>
                              </tr>";
                        $n++;
                    }
                } else {
                    echo "<tr><td colspan='2' class='text-center'>No publications listed.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

        <div class="table-section">
            <h3 class="about-heading-simple">Seminars / Workshops</h3>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="10%">SrNo.</th>
                        <th width="20%">Type</th>
                        <th>Title</th>
                        <th>University / Venue</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sqlCourse = "SELECT * FROM facultycourses WHERE faculty_id = '$id1'";
                $resCourse = $con->query($sqlCourse);
                if ($resCourse && $resCourse->num_rows > 0) {
                    $m = 1;
                    while ($rowCourse = $resCourse->fetch_assoc()) {
                        echo "<tr>
                                <td>$m</td>
                                <td>{$rowCourse['type']}</td>
                                <td>".stripslashes($rowCourse['title'])."</td>
                                <td>{$rowCourse['university']}</td>
                              </tr>";
                        $m++;
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center'>No seminars recorded.</td></tr>";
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
include('main_footer.php'); 
?>