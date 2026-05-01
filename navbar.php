<?php $currentPage = basename($_SERVER['PHP_SELF']); 
$aboutPages    = ['AboutGICW.php','TheFsdCity.php','PrincipalMessage.php','VisionMission.php','Facilities.php'];
$admissionPages= ['Admission.php','Regulations.php','MeritListMain.php','Intermediate.php','Graduate.php','Prospectus.php','FeeStructure.php'];
$examPages     = ['SemesterExaminations.php','AnnualExamination.php'];
$facultyPages  = ['dept_biology.php','dept_botny.php','dept_chemistry.php','dept-computer-science.php','dept_mathematics.php','dept_physics.php','dept_statistic.php','dept_zoology.php','dept_economics.php','dept_education.php','dept_FineArts.php','dept_geography.php','dept_history.php','dept_homeeconomics.php','dept_islamic_study.php','dept_pakistanstudy.php','dept_pholosophy.php','dept_psychology.php','dept_physicaleducation.php','dept_sociology.php','dept_arabic.php','dept_english.php','dept_persion.php','dept_punjabi.php','dept_urdu.php'];
?>
<style>
    /* Navbar Main Styling */
    .navbar.orange {
        background-color: rgba(2, 17, 59, 0.9) !important;
        backdrop-filter: blur(10px);
        padding: 12px 0;
        position: relative;
        width: 100%;
        z-index: 1000;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .navbar-nav .nav-link {
        color: #ffffff !important;
        font-weight: 500;
        font-size: 14px;
        text-transform: uppercase;
        padding: 8px 15px !important;
        transition: 0.3s;
    }

    .navbar-nav .nav-link:hover {
        color: #ff7261 !important;
    }

    /* Active page highlight */
    .navbar-nav .nav-link.active-page,
    .navbar-nav .nav-item.active-dropdown > .nav-link {
        color: #ff7261 !important;
        font-weight: 700;
    }

    /* Dropdown Menus */
    .dropdown-menu {
        background-color: #02113b !important;
        border: none;
        border-radius: 4px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.3);
        margin-top: 0;
        padding: 10px 0;
    }

    .dropdown-item {
        color: #ffffff !important;
        font-size: 13px;
        padding: 10px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        transition: 0.2s;
    }

    .dropdown-item:hover {
        background-color: #ff7261 !important;
        color: #fff !important;
    }

    /* Multi-level Submenu Logic */
    @media (min-width: 992px) {
        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu .submenu {
            display: none;
            position: absolute;
            left: 100%;
            top: 0;
            margin-top: -1px;
        }

        .dropdown-submenu:hover > .submenu {
            display: block;
        }

        .dropdown-item.custom-arrow {
            display: flex !important;
            justify-content: space-between;
            align-items: center;
            padding-right: 15px;
            width: 100%;
        }

        .custom-arrow::after {
            content: "\f105";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            font-size: 12px;
            margin-left: 10px;
        }
    }

    /* Mobile Adjustments */
    @media (max-width: 991px) {
        .navbar.orange {
            position: relative;
            background-color: rgb(2, 17, 59) !important;
        }
        .submenu {
            display: none;
            padding-left: 20px;
            background: rgba(255,255,255,0.05) !important;
        }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark orange">
    <div class="container">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main_nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="main_nav">
            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage=='index.php') ? 'active-page' : ''; ?>" href="index.php">Home</a>
                </li>

                <li class="nav-item dropdown <?php echo in_array($currentPage, $aboutPages) ? 'active-dropdown' : ''; ?>">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">About</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="AboutGICW.php">About GICW</a></li>
                        <li><a class="dropdown-item" href="TheFsdCity.php">The Faisalabad City</a></li>
                        <li><a class="dropdown-item" href="PrincipalMessage.php">Principal Message</a></li>
                        <li><a class="dropdown-item" href="VisionMission.php">Mission & Vision</a></li>
                        <li><a class="dropdown-item" href="Facilities.php">Facilities & Services</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown <?php echo in_array($currentPage, $admissionPages) ? 'active-dropdown' : ''; ?>">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Admission</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="Admission.php">Admission Notice</a></li>
                        <li><a class="dropdown-item" href="Regulations.php">Regulations</a></li>
                        <li><a class="dropdown-item" href="MeritListMain.php">Merit Lists</a></li>
                        <li><a class="dropdown-item" href="Intermediate.php">Intermediate</a></li>
                        <li><a class="dropdown-item" href="Graduate.php">Graduate</a></li>
                        <li><a class="dropdown-item" href="Prospectus.php">Prospectus</a></li>
                        <li><a class="dropdown-item" href="FeeStructure.php">Fee Structure</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown <?php echo in_array($currentPage, $examPages) ? 'active-dropdown' : ''; ?>">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Examinations</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="SemesterExaminations.php">Semester System</a></li>
                        <li><a class="dropdown-item" href="AnnualExamination.php">Annual System</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown <?php echo in_array($currentPage, $facultyPages) ? 'active-dropdown' : ''; ?>">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Faculty</a>
                    <ul class="dropdown-menu">
                        <li class="dropdown-submenu">
                            <a class="dropdown-item custom-arrow" href="#">Faculty of Sciences</a>
                            <ul class="submenu dropdown-menu">
                                <li><a class="dropdown-item" href="dept_biology.php">Biology</a></li>
                                <li><a class="dropdown-item" href="dept_botny.php">Botany</a></li>
                                <li><a class="dropdown-item" href="dept_chemistry.php">Chemistry</a></li>
                                <li><a class="dropdown-item" href="dept-computer-science.php">Computer Science</a></li>
                                <li><a class="dropdown-item" href="dept_mathematics.php">Mathematics</a></li>
                                <li><a class="dropdown-item" href="dept_physics.php">Physics</a></li>
                                <li><a class="dropdown-item" href="dept_statistic.php">Statistics</a></li>
                                <li><a class="dropdown-item" href="dept_zoology.php">Zoology</a></li>
                            </ul>
                        </li>
                        <li class="dropdown-submenu">
                            <a class="dropdown-item custom-arrow" href="#">Arts & Social Sciences</a>
                            <ul class="submenu dropdown-menu">
                                <li><a class="dropdown-item" href="dept_economics.php">Economics</a></li>
                                <li><a class="dropdown-item" href="dept_education.php">Education</a></li>
                                <li><a class="dropdown-item" href="dept_FineArts.php">Fine Arts</a></li>
                                <li><a class="dropdown-item" href="dept_geography.php">Geography</a></li>
                                <li><a class="dropdown-item" href="dept_history.php">History</a></li>
                                <li><a class="dropdown-item" href="dept_homeeconomics.php">Home Economics</a></li>
                                <li><a class="dropdown-item" href="dept_islamic_study.php">Islamic Studies</a></li>
                                <li><a class="dropdown-item" href="dept_pakistanstudy.php">Pakistan Studies</a></li>
                                <li><a class="dropdown-item" href="dept_pholosophy.php">Philosophy</a></li>
                                <li><a class="dropdown-item" href="dept_psychology.php">Psychology</a></li>
                                <li><a class="dropdown-item" href="dept_physicaleducation.php">Physical Education</a></li>
                                <li><a class="dropdown-item" href="dept_sociology.php">Sociology</a></li>
                            </ul>
                        </li>
                        <li class="dropdown-submenu">
                            <a class="dropdown-item custom-arrow" href="#">Faculty of Linguistics</a>
                            <ul class="submenu dropdown-menu">
                                <li><a class="dropdown-item" href="dept_arabic.php">Arabic</a></li>
                                <li><a class="dropdown-item" href="dept_english.php">English</a></li>
                                <li><a class="dropdown-item" href="dept_persion.php">Persian</a></li>
                                <li><a class="dropdown-item" href="dept_punjabi.php">Punjabi</a></li>
                                <li><a class="dropdown-item" href="dept_urdu.php">Urdu</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage=='gallery.php') ? 'active-page' : ''; ?>" href="gallery.php">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage=='news.php') ? 'active-page' : ''; ?>" href="news.php">News</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage=='contactus.php') ? 'active-page' : ''; ?>" href="contactus.php">Contact Us</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<script>
    // Mobile Submenu Toggle logic
    $(document).ready(function() {
        if ($(window).width() < 992) {
            $('.dropdown-submenu a.custom-arrow').on("click", function(e) {
                $(this).next('ul').toggle();
                e.stopPropagation();
                e.preventDefault();
            });
        }
    });
</script>