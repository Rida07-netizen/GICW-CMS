<?php
include 'main_header.php'; 
echo '<link rel="stylesheet" type="text/css" href="main_css/ammara_style.css">';
?>

<style>
    /* 1. Global Font & Colors */
    body, h1, h2, h3, h4, p, a, div {
        font-family: 'Poppins', sans-serif;
    }

    /* Paragraph: Black & Larger */
    p {
        font-size: 1.25rem;
        line-height: 1.6;
        color: #000000;
    }

    /* --- FIXED HERO SECTION: Smooth Cross-fade (No Black Gap) --- */
    .hero-section {
        position: relative;
        height: 500px; /* Thori height barha di hai behtar look ke liye */
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background-color: #222; /* Dark placeholder */
        text-align: center;
    }

    .hero-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        z-index: 1;
    }

    /* Dark Overlay for Text Readability */
    .hero-bg::after {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.45); 
    }

    .bg1 {
        background-image: url('images/fsd11.png');
        animation: crossFade1 3s infinite;
    }

    .bg2 {
        background-image: url('images/fsd33.png');
        animation: crossFade2 3s infinite;
    }

    /* Smooth Transition Logic: Dono images overlap karengi */
    @keyframes crossFade1 {
        0% { opacity: 1; }
        45% { opacity: 1; }  /* Image 1 visible rehti hai */
        55% { opacity: 0; }  /* Ahista se fade out */
        95% { opacity: 0; }  /* Wait state */
        100% { opacity: 1; } /* Wapas fade in */
    }

    @keyframes crossFade2 {
        0% { opacity: 0; }
        45% { opacity: 0; }  /* Wait state */
        55% { opacity: 1; }  /* Image 2 fade in hoti hai */
        95% { opacity: 1; }  /* Visible rehti hai */
        100% { opacity: 0; } /* Fade out */
    }

    .hero-content {
        position: relative;
        z-index: 10;
        color: white;
    }

    .hero-section h1, .hero-section p {
        color: #ffffff !important;
    }
    /* ----------------------------------------------- */

    /* Navigation Box (Stats Box) */
    .stats-box {
        background: #461907; 
        border-radius: 50px;
        padding: 12px 30px;
        margin: -35px auto 20px auto;
        max-width: 850px;
        box-shadow: 0 10px 30px rgba(70, 25, 7, 0.3);
        position: relative;
        z-index: 20;
        border: 1px solid rgba(255,255,255,0.2);
    }

    .stats-box .btn-outline-dark {
        color: #ffffff !important;
        border-color: transparent !important;
        font-weight: bold;
        font-size: 1.1rem;
        transition: all 0.3s ease;
    }

    .stats-box .btn-outline-dark:hover {
        background-color: #ffffff !important;
        color: #461907 !important;
        transform: translateY(-2px);
        border-radius: 50px;
    }

    /* Scroll Animations (Reveal) */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.4s ease-out;
        visibility: hidden;
    }

    .reveal.active {
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
    }

    .section-padding { padding: 40px 0; }

    .img-hover {
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        width: 100%;
        height: 350px;
        object-fit: cover;
    }

    .text-section-title {
        color: #02113b;
        font-weight: bold;
        font-size: 2.5rem;
        margin-bottom: 15px;
    }
</style>

<div class="hero-section">
    <div class="hero-bg bg1"></div>
    <div class="hero-bg bg2"></div>
    <div class="hero-content container">
        <h1 class="display-3 fw-bold">The Faisalabad City</h1>
        <p class="fs-3">Manchester of Pakistan & Hub of Industry</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 text-center">
            <div class="stats-box d-inline-flex flex-wrap justify-content-center gap-2">
                <a href="AboutGICW.php" class="btn btn-outline-dark rounded-pill">About GICW</a>
                <a href="TheFsdCity.php" class="btn btn-outline-dark rounded-pill active" style="background: rgba(255,255,255,0.15);">Faisalabad City</a>
                <a href="PrincipalMessage.php" class="btn btn-outline-dark rounded-pill">Principal Message</a>
                <a href="VisionMission.php" class="btn btn-outline-dark rounded-pill">Vision & Mission</a>
                <a href="Facilities.php" class="btn btn-outline-dark rounded-pill">Facilities</a>
            </div>
        </div>
    </div>

    <div class="row section-padding align-items-center reveal">
        <div class="col-md-6 order-md-1">
            <h2 class="text-section-title">The Manchester of Pakistan</h2>
            <p>Faisalabad is one of the first planned and systematic cities in the sub-continent envisaged by the British Government, named after Sir James Lyall. Lyallpur was the first name ascribed on this fertile land of Sandal Bar.</p>
            <p>The unique bond between Pakistan and Saudi Arabia paved the way to rename the city after the late King Faisal of Saudi Arabia.</p>
        </div>
        <div class="col-md-6 order-md-2 text-center">
            <img src="images/fsd1.png" class="img-fluid img-hover" alt="Faisalabad City History">
        </div>
    </div>

    <div class="row section-padding align-items-center bg-light rounded-3 reveal">
        <div class="col-md-6 order-md-1 text-center">
            <img src="images/fsd2.png" class="img-fluid img-hover" alt="Economic Hub">
        </div>
        <div class="col-md-6 order-md-2 px-md-5">
            <h2 class="text-section-title">Economic Powerhouse</h2>
            <p>Agriculture and industry remains the hallmark of Faisalabad. With the Faisalabad International Airport, Dry Port, and Industrial Zone linked with the Motorway, it facilitates a massive hub of industrial activities.</p>
            <p>The city is currently catering to the needs of more than six million people with a powerful thrust in the textile sector.</p>
        </div>
    </div>

    <div class="row section-padding align-items-center reveal">
        <div class="col-md-6 order-md-1">
            <h2 class="text-section-title">Town Planning & Sports</h2>
            <p>The historical Clock-Tower with Eight Bazars designed after the Union Jack, presents a magnificent example of town planning. It serves as an example for the developing world.</p>
            <p>The city also hosts international matches in its renowned Cricket and Hockey stadiums, producing great leadership in sports and education.</p>
        </div>
        <div class="col-md-6 order-md-2 text-center">
            <img src="images/fsd33.png" class="img-fluid img-hover" alt="Clock Tower Town Planning">
        </div>
    </div>
</div>

<br><br>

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