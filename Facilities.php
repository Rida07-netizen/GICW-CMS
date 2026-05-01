<?php
include 'main_header.php'; 
echo '<link rel="stylesheet" type="text/css" href="main_css/ammara_style.css">';
?>

<style>
    /* Global Font */
    body, h1, h2, h3, h4, p, a, div {
        font-family:'Poppins', sans-serif;
    }

    /* Paragraph: 1.1rem size for better readability */
    p {
        font-size: 1.1rem; 
        line-height: 1.6;
        color: #333333;
        text-align: justify;
        margin-bottom: 10px;
    }

    /* Hero Section */
    .hero-section {
        background:  url('images/clg3.png');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 70px 0;
        text-align: center;
    }
    .hero-section h1, .hero-section p { color: #ffffff !important; 
  text-align:center;}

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
        border: 1px solid rgba(255,255,255,0.2);
    }

    .stats-box .btn-outline-dark {
        color: #ffffff !important;
        border-color: transparent !important;
        font-weight: bold;
        font-size: 1.1rem;
    }

    /* Facility Styling */
    .section-padding { padding: 40px 0; }

    .facility-card {
        padding: 20px;
        transition: all 0.3s ease;
    }

    .text-section-title {
        color: #02113b;
        font-weight: bold;
        font-size: 1.8rem;
        margin-bottom: 15px;
        display: block;
        border-left: 5px solid #461907;
        padding-left: 15px;
    }

    .img-hover {
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .bg-light-custom { background-color: #f8f9fa; border-radius: 20px; }

    /* Reveal Animation */
    .reveal {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.9s ease-out;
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
        <h1 class="display-4 fw-bold">Facilities & Services</h1>
        <p class="fs-4">Empowering Students with World-Class Resources</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 text-center">
            <div class="stats-box d-inline-flex flex-wrap justify-content-center gap-2">
                <a href="AboutGIGCW.php" class="btn btn-outline-dark rounded-pill">About GIGCW</a>
                <a href="TheFsdCity.php" class="btn btn-outline-dark rounded-pill">Faisalabad City</a>
                <a href="PrincipalMessage.php" class="btn btn-outline-dark rounded-pill">Principal Message</a>
                <a href="VisionMission.php" class="btn btn-outline-dark rounded-pill">Vision & Mission</a>
                <a href="Facilities.php" class="btn btn-outline-dark rounded-pill active" style="background: rgba(255,255,255,0.1);">Facilities</a>
            </div>
        </div>
    </div>

    <div class="row section-padding align-items-center reveal">
        <div class="col-md-7">
            <span class="text-section-title"> Library</span>
            <p>An effective use of information resources is a necessary pre-condition to academic success. The college library acts as a gateway to information and knowledge, housing hundreds of books and famous daily newspapers in Urdu and English.</p>
            
            <span class="text-section-title mt-4"> Co-Curricular Activities</span>
            <p>Different societies arrange functions like Quran-O-Hadees, Speeches, and Quiz Programmes. Annual Sports Day and Prize Distribution Ceremony are regular features where students win at provincial levels.</p>
        </div>
        <div class="col-md-5">
            <img src="images/sec2.png"class="img-fluid img-hover" alt="Library">
        </div>
    </div>

    <div class="row section-padding align-items-center bg-light-custom reveal px-3">
        <div class="col-md-5 text-center">
            <img src="images/sec1.png" class="img-fluid img-hover" alt="Campus Facilities">
        </div>
        <div class="col-md-7 px-md-5">
            <span class="text-section-title"> Civil Defence & Girls Guide</span>
            <p>Girls Guide is an effective organization where students are always ready to help. They actively take part in camp training and win prestigious prizes for the college.</p>
              <span class="text-section-title mt-4"> Security Measures</span>
            <p>Comprehensive security includes fencing, CCTV cameras, barriers, and a dedicated security committee. Visitors are strictly monitored via visitor cards and CNIC checks.</p>
        </div>
    </div>


            
           

    <div class="row section-padding align-items-center reveal">
        <div class="col-md-7">
            <span class="text-section-title"> College Magazine</span>
            <p>"Sarosh" is the yearly college magazine, divided into Urdu, English, and Punjabi sections. It provides a platform for students to polish their creative writing skills.</p>
            
            <span class="text-section-title mt-4"> Identity Card</span>
            <p>The College Card is the primary identity of a student. It is mandatory for every student to keep it with her at all times to maintain campus discipline and security.</p>
        </div>
        <div class="col-md-5">
            <img src="images/sec3.png" class="img-fluid img-hover" alt="Student Life">
        </div>
    </div>

    <div class="row section-padding align-items-center bg-light-custom reveal px-3">
        <div class="col-md-5 text-center">
            <img src="images/sec4.png" class="img-fluid img-hover" alt="Security">
        </div>
        <div class="col-md-7 px-md-5">
            <span class="text-section-title">Anti-Dengue Campaign</span>
            <p>As per H.E.C instructions, campaigns are regularly observed through lectures, awareness walks, and workshops to educate students about preventing this disease.</p>
            <span class="text-section-title mt-4">4. Medical Facility</span>
            <p>The health of our students is a priority. A dedicated dispensary is available within the campus to provide immediate first aid and medical assistance.</p>
        </div>
    </div> 
           

    <div class="row section-padding align-items-center reveal mb-5">
        <div class="col-md-7">
            <span class="text-section-title">Tutorial Group System</span>
            <p>Students are divided into tutorial groups where each group receives special attention from a tutor for intellectual uplift and discussion of individual qualities.</p>
            
            <span class="text-section-title mt-4"> Scholarships & Fee Concession</span>
            <p>The Government awards University and Board level scholarships based on merit. Financial support is provided to deserving students to ensure education for all.</p>
        </div>
        <div class="col-md-5">
            <img src="images/sec6.png" class="img-fluid img-hover" alt="Scholarships">
        </div>
    </div>
</div>

<script>
    function handleScroll() {
        var reveals = document.querySelectorAll(".reveal");
        var windowHeight = window.innerHeight;
        reveals.forEach(function(element) {
            var elementTop = element.getBoundingClientRect().top;
            if (elementTop < windowHeight - 50) {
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