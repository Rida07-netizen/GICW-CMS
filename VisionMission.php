<?php
include 'main_header.php'; 
echo '<link rel="stylesheet" type="text/css" href="main_css/ammara_style.css">';
?>

<style>
    /* Global Font & Colors */
    body, h1, h2, h3, h4, p, a, div, li {
        font-family: 'Poppins', sans-serif;
    }

    p, li {
        font-size: 1.0rem; /* Same as Principal Message for consistency */
        line-height: 1.8;
        color: #000000;
    }

    /* Hero Section */
    .hero-section {
        background:  url('images/clg7.png');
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

    /* Content Layout */
    .section-padding { padding: 60px 0; }

    .text-section-title {
        color: #02113b;
        font-weight: bold;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    .img-hover {
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        width: 100%;
        height: 350px;
        object-fit: cover;
    }

    /* List styling */
    .vision-list {
        list-style: none;
        padding-left: 0;
    }
    .vision-list li {
        margin-bottom: 15px;
        position: relative;
        padding-left: 30px;
    }
    .vision-list li::before {
        content: "✔"; /* Modern bullet point */
        position: absolute;
        left: 0;
        color: #461907;
        font-weight: bold;
    }

    /* Reveal Animation */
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
        <h1 class="display-3 fw-bold">Mission & Vision</h1>
        <p class="fs-3">Enlightening Souls, Empowering Women</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 text-center">
            <div class="stats-box d-inline-flex flex-wrap justify-content-center gap-2">
                <a href="AboutGICW.php" class="btn btn-outline-dark rounded-pill">About GICW</a>
                <a href="TheFsdCity.php" class="btn btn-outline-dark rounded-pill">Faisalabad City</a>
                <a href="PrincipalMessage.php" class="btn btn-outline-dark rounded-pill">Principal Message</a>
                <a href="VisionMission.php" class="btn btn-outline-dark rounded-pill active" style="background: rgba(255,255,255,0.1);">Vision & Mission</a>
                <a href="Facilities.php" class="btn btn-outline-dark rounded-pill">Facilities</a>
            </div>
        </div>
    </div>

    <div class="row section-padding align-items-center reveal">
        <div class="col-md-7">
            <h2 class="text-section-title">Our Mission</h2>
            <p></p>The provision of motivational and transformational learning environment with a futuristic approach for psychological and ethical development of students in accordance with ideology of Pakistan and Islamic principles.
            <p>We aim at bringing positive transformation in women to develop leaders, innovators, and nation builders who contribute meaningfully to society.</p>
        </div>
        <div class="col-md-5">
            <img src="images/clg1.jpeg" class="img-fluid img-hover" alt="College Mission">
        </div>
    </div>

    <div class="row section-padding align-items-center bg-light rounded-3 reveal">
        <div class="col-md-5">
            <img src="images/clg3.jpeg" class="img-fluid img-hover" alt="College Vision">
        </div>
        <div class="col-md-7 px-md-5">
            <h2 class="text-section-title">Our Vision</h2>
            <ul class="vision-list"> 
                <li>Turn this glorious alma mater into a center of excellence.</li>
                <li>Empower women by equipping them with the weapon of education and great confidence.</li>
                <li>Prepare women to confront future challenges sagaciously in the light of the Holy Quran and Sunnah.</li>
                <li>Groom and develop inherent leadership skills in every student.</li>
                <li>Promote education in line with modern trends by offering a wide range of disciplines.</li>
                <li>Inculcate an acute sense of social responsibility for becoming productive citizens.</li>
            </ul>
        </div>
    </div>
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