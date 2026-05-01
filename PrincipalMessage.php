<?php
include 'main_header.php'; 
echo '<link rel="stylesheet" type="text/css" href="main_css/ammara_style.css">';
?>

<style>
    /* 1. Global Font & Colors */
    body, h1, h2, h3, h4, p, a, div {
        font-family: 'Poppins', sans-serif;
    }

    /* Hero Section: White Text */
    .hero-section {
        background:  url('images/clg2.png');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 0;
        text-align: center;
    }
    .hero-section h1, .hero-section p { color: #ffffff !important; }

    /* Navigation Pill Box */
    .stats-box {
        background: #461907; 
        border-radius: 50px;
        padding: 12px 30px;
        margin: -35px auto 30px auto;
        max-width: 850px;
        box-shadow: 0 10px 30px rgba(70, 25, 7, 0.3);
        position: relative;
        z-index: 10;
    }

    .stats-box .btn-outline-dark {
        color: #ffffff !important;
        border-color: transparent !important;
        font-weight: bold;
        font-size: 1.1rem;
    }

    /* 2. Principal Message Content Styling */
    .section-padding { padding: 60px 0; }

    .text-section-title {
        color: #02113b;
        font-weight: bold;
        font-size: 2rem;
        margin-bottom: 20px; /* Reduced space under title */
    }

    .message-content p {
        font-size: 1.0rem !important;
        line-height: 1.7; /* Tightened line height slightly */
        color: #000000;
        text-align: justify;
        margin-top: 0 !important; /* REMOVES EXTRA SPACE AT TOP */
        padding-top: 0 !important;
    }

    /* Image Styling with Gap */
    .principal-img-container {
        padding-left: 60px; /* Big gap between text and image */
    }

    .img-hover {
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        width: 100%;
        max-height: 550px;
        object-fit: cover;
    }

    /* Signature Styling */
    .signature-block {
        border-left: 5px solid #461907;
        padding-left: 25px;
        margin-top: 30px;
    }

    /* 3. Reveal Animation */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.5s ease-out;
        visibility: hidden;
    }
    .reveal.active {
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
    }
</style>

<div class="hero-section">
    <div class="container">
        <h1 class="display-3 fw-bold">Principal's Message</h1>
        <p class="fs-3">Leadership & Vision for Excellence</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 text-center">
            <div class="stats-box d-inline-flex flex-wrap justify-content-center gap-2">
                <a href="AboutGICW.php" class="btn btn-outline-dark rounded-pill">About GICW</a>
                <a href="TheFsdCity.php" class="btn btn-outline-dark rounded-pill">Faisalabad City</a>
                <a href="PrincipalMessage.php" class="btn btn-outline-dark rounded-pill active" style="background: rgba(255,255,255,0.1);">Principal Message</a>
                <a href="VisionMission.php" class="btn btn-outline-dark rounded-pill">Vision & Mission</a>
                <a href="Facilities.php" class="btn btn-outline-dark rounded-pill">Facilities</a>
            </div>
        </div>
    </div>

    <?php
    include "config.php";
    $sql = "SELECT * FROM principalmsg";
    $result = mysqli_query($conn, $sql) or die("Query Failed.");
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
    ?>
    <div class="row section-padding align-items-start reveal">
        
        <div class="col-md-7">
            <h2 class="text-section-title">Worthy Principal's Note</h2>
            
            <div class="message-content">
                <?php 
                    // trim removes extra hidden spaces/newlines from start and end
                    $clean_msg = trim($row['Principal_msg']);
                    echo '<p>' . nl2br($clean_msg) . '</p>'; 
                ?>
            </div>
            
            <div class="signature-block">
                <h3 class="fw-bold mb-1" style="color: #461907;"><?php echo $row['Principal_Name']; ?></h3>
                <p class="mb-0 text-dark" style="font-size: 1.3rem;"><strong>Principal</strong></p>
                <p class="text-muted" style="font-size: 1.1rem;">Govt. Islamia Graduate College for Women, Faisalabad</p>
            </div>
        </div>

        <div class="col-md-5 principal-img-container">
            <?php if ($row['Principal_img'] != ""): ?>
                <img src="admin/upload/<?php echo $row['Principal_img']; ?>" class="img-fluid img-hover shadow-lg" alt="Principal Image">
            <?php else: ?>
                <div class="p-5 bg-light rounded-3 text-center"><h3>Image Placeholder</h3></div>
            <?php endif; ?>
        </div>

    </div>
    <?php 
        } 
    } 
    ?>
</div>

<script>
    function handleScroll() {
        var reveals = document.querySelectorAll(".reveal");
        var windowHeight = window.innerHeight;
        reveals.forEach(function(element) {
            var elementTop = element.getBoundingClientRect().top;
            var elementBottom = element.getBoundingClientRect().bottom;
            if (elementTop < windowHeight - 50 && elementBottom > 50) {
                element.classList.add("active");
            } else {
                element.classList.remove("active");
            }
        });
    }
    window.addEventListener("scroll", handleScroll);
    window.addEventListener("load", handleScroll);
</script>

<?php include 'main_footer.php'; ?>