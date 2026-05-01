<?php
include "config.php";
session_start();

if (!isset($_SESSION["username"])) {
   header("Location:{$hostname}/admin/");
}

// Get current page filename to highlight active nav item
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <title>ADMIN Panel</title>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
   <link rel="stylesheet" href="../css/bootstrap.min.css" />
   <link rel="stylesheet" href="../css/font-awesome.css">
   <link rel="stylesheet" href="../css/style.css">
</head>

<body>
   <!-- HEADER -->
   <div id="header-admin">
      <div class="container">
         <div class="row">
            <div class="col-md-9">
               <h2 style="color:white">Govt. Islamia College for Women Faisalabad</h2>
            </div>
            <div class="col-md-3">
               <h2><a href="logout.php" class="admin-logout">Hello <?php echo $_SESSION["username"]; ?>! logout</a></h2>
            </div>
         </div>
      </div>
   </div>
   <!-- /HEADER -->

   <!-- Menu Bar -->
   <div id="admin-menubar">
      <div class="container-fluid">
         <ul class="admin-menu">

            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'post.php') ? 'active' : ''; ?>" href="post.php">Post</a>
            </li>

            <?php if ($_SESSION["user_role"] == '1') { ?>

            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'category.php') ? 'active' : ''; ?>" href="category.php">Category</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'users.php') ? 'active' : ''; ?>" href="users.php">Users</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>" href="settings.php">Settings</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>" href="gallery.php">Gallery</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'principalMsg.php') ? 'active' : ''; ?>" href="principalMsg.php">Principal Message</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'maritList.php') ? 'active' : ''; ?>" href="maritList.php">Merit List</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'prospectus.php') ? 'active' : ''; ?>" href="prospectus.php">Prospectus</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'Admission-policy.php') ? 'active' : ''; ?>" href="Admission-policy.php">Admission Policy</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'magazine.php') ? 'active' : ''; ?>" href="magazine.php">Magazine</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'Semester-calendar.php') ? 'active' : ''; ?>" href="Semester-calendar.php">Semester Calendar</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'sem-Datesheet.php') ? 'active' : ''; ?>" href="sem-Datesheet.php">Semester Datesheet</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'sem-SchemeOfStudy.php') ? 'active' : ''; ?>" href="sem-SchemeOfStudy.php">Semester SchemeOfStudy</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'AnnualDatesheet.php') ? 'active' : ''; ?>" href="AnnualDatesheet.php">Annual Datesheet</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'AnnualResult.php') ? 'active' : ''; ?>" href="AnnualResult.php">Annual Result</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'AnnualSyllbus.php') ? 'active' : ''; ?>" href="AnnualSyllbus.php">Annual Syllabus F.A/F.Sc</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'annualsyllbus_ba_bsc.php') ? 'active' : ''; ?>" href="annualsyllbus_ba_bsc.php">Annual Syllabus B.A/B.Sc</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'AnnualModalPapers_ba_bsc.php') ? 'active' : ''; ?>" href="AnnualModalPapers_ba_bsc.php">Modal Paper B.A/B.Sc</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'AnnualModalPapers_fa_fsc.php') ? 'active' : ''; ?>" href="AnnualModalPapers_fa_fsc.php">Modal Paper F.A/F.Sc</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'Newsletter.php') ? 'active' : ''; ?>" href="Newsletter.php">Newsletter</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'about_insert_data.php') ? 'active' : ''; ?>" href="about_insert_data.php">Department Info</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'dept_schemeofstudy.php') ? 'active' : ''; ?>" href="dept_schemeofstudy.php">Scheme of Study</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'get_fucalty_data.php') ? 'active' : ''; ?>" href="get_fucalty_data.php">Faculty Info</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'get_publication.php') ? 'active' : ''; ?>" href="get_publication.php">Publications</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'get_course.php') ? 'active' : ''; ?>" href="get_course.php">Courses Taught</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'get_intermediate_schemeofstudy.php') ? 'active' : ''; ?>" href="get_intermediate_schemeofstudy.php">Intermediate Scheme of Study</a>
            </li>
            <li class="nav-item">
               <a class="nav-link <?php echo ($current_page == 'get_graduation_schemeofstudy.php') ? 'active' : ''; ?>" href="get_graduation_schemeofstudy.php">Graduation Scheme of Study</a>
            </li>

            <?php } ?>

         </ul>
      </div>
   </div>
   <!-- /Menu Bar -->

<script>
   var navbar = document.querySelector('#admin-menubar .container-fluid');
   var activeLink = document.querySelector('#admin-menubar .nav-link.active');

   // Scroll active nav item into the center of the navbar
   if (activeLink) {
      var navbarWidth = navbar.offsetWidth;
      var linkOffset = activeLink.offsetLeft;
      var linkWidth  = activeLink.offsetWidth;
      navbar.scrollLeft = linkOffset - (navbarWidth / 2) + (linkWidth / 2);
   }

   // Save scroll position whenever user manually scrolls
   navbar.addEventListener('scroll', function () {
      sessionStorage.setItem('navbarScroll', navbar.scrollLeft);
   });
</script>