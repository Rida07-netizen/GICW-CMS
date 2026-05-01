<?php
include 'main_header.php'; 
echo '<link rel="stylesheet" type="text/css" href="main_css/ammara_style.css">';
?>

<style>
    /* Global Font */
    body, h1, h2, h3, h4, p, a, div {
        font-family: 'Poppins', sans-serif;
    }

    /* --- UPDATED: Infinite Fade In/Out Animation --- */
    @keyframes infiniteFade {
        0% { opacity: 0.5; }   /* Shuru mein halki transparent */
        50% { opacity: 1; }    /* Darmiyan mein poori nazar aaye */
        100% { opacity: 0.5; } /* Phir halki transparent */
    }

    .hero-section {
        background: linear-gradient(rgba(22, 21, 21, 0.6), rgba(21, 19, 19, 0.6)), url('images/clg3.png');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 100px 0;
        text-align: center;
        
        /* 4 seconds ka loop jo bar bar chalta rahega */
        animation: infiniteFade 4s ease-in-out infinite; 
    }

    /* Hero Text Fix (Text hamesha white rahega) */
    .hero-section h1, .hero-section p {
        color: #ffffff !important;
    }

    /* Paragraph style for main body */
    p {
        font-size: 1.25rem; 
        line-height: 1.6;
        color: #000000; 
    }

    /* Scroll Reveal Animation */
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

    /* Stats Box Styles */
    .stats-box {
        background: #461907; 
        border-radius: 50px; 
        padding: 12px 30px;  
        margin: -35px auto 20px auto; 
        max-width: 850px;    
        box-shadow: 0 10px 30px rgba(70, 25, 7, 0.3);
        position: relative;
        z-index: 10;
        border: 1px solid rgba(255,255,255,0.2);
    }

    .stats-box .btn-outline-dark {
        color: #ffffff !important;
        border-color: transparent !important; 
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .stats-box .btn-outline-dark:hover {
        background-color: #ffffff !important;
        color: #461907 !important; 
        border-radius: 50px;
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

    .prayer-card {
        background-color: #f8f9fa;
        border: 2px solid #461907; 
        padding: 40px;
        border-radius: 20px;
        margin: 50px 0;
    }
</style>

<div class="hero-section">
    <div class="container">
        <h1 class="display-3 fw-bold">About GIGCW</h1>
        <p class="fs-3">“Education gives you courage to rise, lead, and inspire.”</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 text-center">
            <div class="stats-box d-inline-flex flex-wrap justify-content-center gap-2">
                <a href="TheFsdCity.php" class="btn btn-outline-dark rounded-pill">Faisalabad City</a>
                <a href="PrincipalMessage.php" class="btn btn-outline-dark rounded-pill">Principal Message</a>
                <a href="VisionMission.php" class="btn btn-outline-dark rounded-pill">Vision & Mission</a>
                <a href="Facilities.php" class="btn btn-outline-dark rounded-pill">Facilities</a>
            </div>
        </div>
    </div>

    <div class="row section-padding align-items-center reveal">
        <div class="col-md-6 order-md-1">
            <h2 class="text-section-title">A Legacy of Excellence</h2>
            <p>Situated in the heart of Faisalabad, GIGCW has emerged as a leading center of learning for women since 1963. The journey started as an Intermediate College and quickly evolved into a Post-Graduate institution by 2002.</p>
        </div>
        <div class="col-md-6 order-md-2 text-center">
            <img src="images/clg2.png" class="img-fluid img-hover" alt="GIGCW Campus">
        </div>
    </div>

    <div class="row section-padding align-items-center bg-light rounded-3 reveal">
        <div class="col-md-6 order-md-1 text-center">
            <img src="images/clg5.png" class="img-fluid img-hover" alt="Academics">
        </div>
        <div class="col-md-6 order-md-2 px-md-5">
            <h2 class="text-section-title">Academic Growth</h2>
            <p>Affiliated with BISE Faisalabad and GC University. We offer BS(Hons) and Master's degrees in English, Economics, Psychology, and Fine Arts.</p>
        </div>
    </div>

    <div class="row section-padding align-items-center reveal">
        <div class="col-md-6 order-md-1">
            <h2 class="text-section-title">Expansion & Facilities</h2>
            <p>In 2002, 44 Kanals of land were added. By 2018, a state-of-the-art Science Block was inaugurated to meet 21st-century education demands.</p>
        </div>
        <div class="col-md-6 order-md-2 text-center">
            <img src="images/clg3.png" class="img-fluid img-hover" alt="Science Block">
        </div>
    </div>

    <div class="row section-padding align-items-center bg-light rounded-3 reveal">
        <div class="col-md-6 order-md-1 text-center">
            <img src="images/clg44.png" class="img-fluid img-hover" alt="Awards">
        </div>
        <div class="col-md-6 order-md-2 px-md-5">
            <h2 class="text-section-title">Outstanding Achievements</h2>
            <p>Our students consistently secure top positions in Board and University examinations, reflecting excellence since the college's inception.</p>
        </div>
    </div>
</div>

<div class="container reveal">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="prayer-card text-center shadow">
                <p class="fst-italic fs-3 mb-4">
                    "Under the prudent leadership of <strong>Prof. Dr. Naheed Qadir</strong>, GIGCW is making progress by leaps and bounds. May it bring a good name to the nation and uplift its pride!"
                </p>
                <h1 class="fw-bold" style="color: #02113b; letter-spacing: 3px;">Ameen!</h1>
            </div>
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