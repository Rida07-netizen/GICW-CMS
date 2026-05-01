<?php
include "config.php";
session_start();

if (!isset($_SESSION["username"])) {
   header("Location:{$hostname}/admin/");
}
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
               <a class="nav-link active" href="post.php">Post</a>
            </li>

            <?php if ($_SESSION["user_role"] == '1') { ?>

            <li class="nav-item">
               <a class="nav-link" href="category.php">Category</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="users.php">Users</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="settings.php">Settings</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="gallery.php">Gallery</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="principalMsg.php">Principal Message</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="maritList.php">Merit List</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="prospectus.php">Prospectus</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="Admission-policy.php">Admission Policy</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="magazine.php">Magazine</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="Semester-calendar.php">Semester Calendar</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="sem-Datesheet.php">Semester Datesheet</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="sem-SchemeOfStudy.php">Semester SchemeOfStudy</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="AnnualDatesheet.php">Annual Datesheet</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="AnnualResult.php">Annual Result</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="AnnualSyllbus.php">Annual Syllabus F.A/F.Sc</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="annualsyllbus_ba_bsc.php">Annual Syllabus B.A/B.Sc</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="AnnualModalPapers_ba_bsc.php">Modal Paper B.A/B.Sc</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="AnnualModalPapers_fa_fsc.php">Modal Paper F.A/F.Sc</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="Newsletter.php">Newsletter</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="about_insert_data.php">Department Info</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="dept_schemeofstudy.php">Scheme of Study</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="get_fucalty_data.php">Faculty Info</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="get_publication.php">Publications</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="get_course.php">Courses Taught</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="get_intermediate_schemeofstudy.php">Intermediate Scheme of Study</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="get_graduation_schemeofstudy.php">Graduation Scheme of Study</a>
            </li>

            <?php } ?>

         </ul>
      </div>
   </div>
   <!-- /Menu Bar -->