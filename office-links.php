<!-- ============= -->
<div class="container-fluid" data-aos="fade-up">
  <div class="row">
    <div class="col-md-3 ">
      <br>
      <a href="https://kashmircommittee.punjab.gov.pk/">
        <img class="img-fluid office_img" src="home_images\kashmir.PNG" style="height: 250px; width: 350px;">
      </a>
    </div>
    <div class="col-md-6">
      <!-- links -->
      <div class="containner-fluid">
        <div class="row links">
          <div class="col-md-6 col-sm-6">
            <!-- College Magazen -->
            <br>
            <a href="magazine.php">
              <img class="img-fluid" src="home_images\megazine\colMagazine1.jpeg"></a>
          </div>
          <div class="col-md-6 col-sm-6">
            <!-- Newsletter -->
            <br>

            <?php
            include "config.php";

            $sql = "SELECT *
                             FROM newsletter 
                             ORDER BY newsletter.id";


            $result = mysqli_query($conn, $sql) or die("Query Failed.");
            if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {

            ?>

                <a href="admin/images/<?php echo $row['Newsletter_file']; ?>" target="_blank" alt="">
                  <img src=" admin/images/<?php echo $row['cover_image']; ?>"></a>
            <?php
              }
            } else {
              echo "<h3>NO Result Found.</h3>";
            }
            ?>
          </div>

          <div class="col-md-6 col-sm-6">
            <!-- Office 365 -->
            <br>
            <a href="https://www.microsoft.com/en/microsoft-365/compare-all-microsoft-365-products-b?&market=pk&ef_id=CjwKCAjw_qb3BRAVEiwAvwq6VjuMbShk62gY4W-QEOtZbKAFdVT1hBCCq1ZzUFsm2-G3WY-9RcYdpRoCiKEQAvD_BwE:G:s&ef_id=CjwKCAjw_qb3BRAVEiwAvwq6VjuMbShk62gY4W-QEOtZbKAFdVT1hBCCq1ZzUFsm2-G3WY-9RcYdpRoCiKEQAvD_BwE:G:s&OCID=AID2000750_SEM_OjwYgZjh&MarinID=sOjwYgZjh|430675693564|%2Boffice%20%2B365|b|c||55258418807|aud-312771920629:kwd-326328774884&lnkd=Google_O365SMB_Brand&gclid=CjwKCAjw_qb3BRAVEiwAvwq6VjuMbShk62gY4W-QEOtZbKAFdVT1hBCCq1ZzUFsm2-G3WY-9RcYdpRoCiKEQAvD_BwE&activetab=tab:primaryr2">
              <img class="img-fluid" src="home_images\office.png"></a>
          </div>
          <div class="col-md-6 col-sm-6">
            <!-- IT Academy -->
            <br>
            <a href="Prospectus.php">
              <img class="img-fluid" src="home_images\pro\prospectus3.png">

          </div>

        </div>
      </div>
      <!-- links -->
    </div>
    <div class="col-md-3">
      <br>
      <!-- 
      <a href="Prospectus.php">
        <img class="img-fluid" src="home_images\prospactus.jpeg"> -->
      <a href="Admission.php">
        <img class="img-fluid office_img" src="home_images\admission4.jpg" style="height: 250px; width: 350px;"></a>
      </a>
    </div>
  </div>
</div>