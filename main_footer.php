<style>
/* ================= FOOTER THEME ================= */
#footer {
    background-color: #4d2703 !important;
    color: #ffffff !important;
    padding-top: 40px;
    border-top: 4px solid #ff7261;
    font-family: 'Poppins', sans-serif;
}

#footer h4 {
    color: #ff7261;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 2px solid rgba(255, 114, 97, 0.3);
}

#footer p, #footer a {
    color: #cfe2ff !important;
    font-size: 14px;
    transition: 0.3s;
    text-decoration: none;
}

#footer a:hover {
    color: #ff7261 !important;
    padding-left: 5px;
}

#footer i {
    margin-right: 10px;
    color: #ff7261;
}

.dim-blue {
    background: #010a24;
    padding: 15px 0;
    margin-top: 30px;
    border-top: 1px solid rgba(255,255,255,0.1);
    text-align: center;
    font-size: 13px;
}

/* Scroll to Top Button */
#myBtn {
    display: none;
    position: fixed;
    bottom: 20px;
    right: 30px;
    z-index: 99;
    border: none;
    outline: none;
    background-color: #ff7261;
    color: white;
    cursor: pointer;
    padding: 15px;
    border-radius: 50px;
    font-size: 18px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    transition: 0.3s;
}

#myBtn:hover {
    background-color: #02113b;
    transform: translateY(-5px);
}
</style>

<button class="fas fa-angle-up" onclick="topFunction()" id="myBtn" title="Go to top"></button>

<footer class="page-footer" id="footer" data-aos="fade-up">
  <div class="container text-center text-md-left">
    <div class="row">
      
      <div class="col-md-3 mx-auto mb-4">
        <h4 class="text-uppercase">Information About</h4>
        <p><i class="fas fa-address-card"></i> <a href="AboutGICW.php">About GICW</a></p>
        <p><i class="fas fa-sign-in-alt"></i> <a href="#">Faculty Login</a></p>
        <p><i class="fas fa-pen"></i> <a href="SemesterExaminations.php">Examinations</a></p>
        <p><i class="fas fa-graduation-cap"></i> <a href="SemesterScheme.php">Scheme of Studies</a></p>
        <p><i class="fas fa-user-graduate"></i> <a href="Admission.php">Admission</a></p>
      </div>

      <div class="col-md-3 mx-auto mb-4">
        <h4 class="text-uppercase">Resources</h4>
        <p><i class="fa fa-download"></i> <a href="downloads.php">Download</a></p>
        <p><i class="fas fa-envelope"></i> <a href="https://mail.google.com/mail/">GICW Email Login</a></p>
        <p><i class="fab fa-leanpub"></i> <a href="Prospectus.php">Prospectus</a></p>
        <p><i class="far fa-id-card"></i> <a href="magazine.php">Magazine</a></p>
      </div>

      <div class="col-md-3 mx-auto mb-4">
        <h4 class="text-uppercase">About Us</h4>
        <p><i class="fas fa-image"></i> <a href="Gallery.php">Gallery</a></p>
        <p><i class="far fa-newspaper"></i> <a href="news.php">News & Updates</a></p>
        <p><i class="fab fa-pagelines"></i> <a href="Facilities.php">Facilities</a></p>
        <p><i class="fas fa-book-reader"></i> <a href="REGULATIONS.php">Regulations</a></p>
      </div>

      <div class="col-md-3 mx-auto mb-md-0 mb-4">
        <h4 class="text-uppercase">Contact US</h4>
        <p><i class="fas fa-home"></i> Eid Gah Road, Faisalabad</p>
        <p><i class="fas fa-envelope"></i> Info@gicwf.edu.pk</p>
        <p><i class="fas fa-phone"></i> 041 9200557</p>
      </div>

    </div>
  </div>

  <div class="container-fluid dim-blue">
    <?php
    include "config.php";
    $sql = "SELECT * FROM settings";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<span>" . $row['footerdesc'] . "</span>";
      }
    } else {
        echo "<span>&copy; " . date('Y') . " Govt. Islamia Graduate College for Women, Faisalabad.</span>";
    }
    ?>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
  // Initialize AOS
  AOS.init({ duration: 1000, once: true });

  // Scroll to Top Logic
  var mybutton = document.getElementById("myBtn");
  window.onscroll = function() {
    if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
      mybutton.style.display = "block";
    } else {
      mybutton.style.display = "none";
    }
  };

  function topFunction() {
    window.scrollTo({top: 0, behavior: 'smooth'});
  }
</script>