<?php
include 'main_header.php';
?>
    <link rel="stylesheet" href="main_css\ammara_style.css">
<!------------------------------------content---------------------------------->
<br>

<div class="container-fluid">
	<div class="row ">
		<div class=" col-sm-3 ">
	<div class="abtlink" id="abtlink">
		<span class="about-heading">ADMISSIONS</span>
	<div class="list-group">
    <a href="Admission.php"  class="list-group-item list-group-item-action  list">ADMISSION NOTICE</a>
    <a href="Regulations.php" style="background-color: rgb(2, 17, 59);" class="list-group-item list-group-item-action active list">REGULATIONS</a>
    <a href="MeritListMain.php"  class="list-group-item list-group-item-action list">MERIT LIST</a>
    <a href="Intermediate.php"  class="list-group-item list-group-item-action  list">INTERMEDIATE</a>
    <a href="Graduate.php"  class="list-group-item list-group-item-action list">GRADUATE</a>
    <a href="Prospectus.php" class="list-group-item list-group-item-action  list">PROSPECTUS</a>
    <a href="FeeStructure.php" class="list-group-item list-group-item-action  list">FEE STRUCTURE</a>
</div>
</div>
  </div>
  
	<div class="col-sm-9">
   <span class="about-heading" >REGULATIONS</span>
   <ul>
     <li class="list_margin" type=disc><p class="paragraph">The applicants may obtain admission forms along with the prospectus from the College.</p></li>
    <li class="list_margin" type=disc><p class="paragraph">They are required to fill out the form in their own handwriting.</p></li>
    <li class="list_margin" type=disc><p class="paragraph">The agreement at the back of the form must be signed by the applicant as well as by the parents or guardian.</p></li>
    <li class="list_margin" type=disc><p class="paragraph">The College will display a list of the provisionally selected candidates on the College Notice Board and/or the College website.</p></li>
    <li class="list_margin" type=disc><p class="paragraph">The selected candidates will pay/deposit admission fee and other dues within the notified dates, Otherwise their admission will automatically be cancelled</p></li>
  </ul>
   <span id="accordion" class="myaccordion">
    <div class="card">
      <div class="card-header" id="headingFour">
        <h2 class="mb-0">
          <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; DUCUMENTS REQUIRED FOR ADMISSION
            <span class="fa-stack fa-sm">
              <i class="fas fa-circle fa-stack-2x"></i>
              <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
            </span>
          </button>
        </h2>
      </div>
      <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
        <div class="card-body">
        <ul >
     <li class="list_margin" type=disc>Testimonials/Certificates of Board/Result Card of Matric(2 copies)</li>
  <li class="list_margin" type=disc>Passport size photos (04) with written name of candidate, father's name and session on the back of each photo.</li>
  <li class="list_margin" type=disc>Character certificate/ Provisional Certificate of school </li>
  <li class="list_margin" type=disc>Computerized National identity card of father</li>
  <li class="list_margin" type=disc> Domicile Certificate </li>
  <li class="list_margin" type=disc> NOC if applicable </li>
          </ul>
          </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header" id="headingFive">
        <h2 class="mb-0">
          <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    ADMISSION REQUIREMENTS
            <span class="fa-stack fa-sm">
              <i class="fas fa-circle fa-stack-2x"></i>
              <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
            </span>
          </button>
        </h2>
      </div>
      <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordion">
        <div class="card-body">
          <ul>
            <li class="list_margin" type=disc><p class="paragraph"> The candidate Should have passed metric or O level examination from an institution recognized by the Government.</p></li>
            <li class="list_margin" type=disc><p class="paragraph"></p> Private students are also considered for admission if they fall on merit and given age-limit.
              They should have passed metric from any B.I.S.E located in Pakistan or from any other examining body recognized by the education department
               of the Punjab or Government of Pakistan.</p></li>
            <li class="list_margin" type=disc><p class="paragraph"></p> The admission of Pre-medical, Pre-engineering and I.C.S will be Strictly on merit.</p></li>
            <li class="list_margin" type=disc><p class="paragraph"></p>Wrongly filled and incomplete admission forms will not be accepted.</p></li>
             <li class="list_margin" type=disc><p class="paragraph"></p>Submission of admission forms after due date will not be entertained.</p></li>
             <li class="list_margin" type=disc><p class="paragraph"></p> List of selected candidates shall be displayed on the notice board of the College as per schedule.</p></li>
             <li class="list_margin" type=disc><p class="paragraph"></p> The selected candidates shall pay admission dues within the notified dates otherwise their admission will be considered cancelled.</p></li>
              <li class="list_margin" type=disc><p class="paragraph"></p>Deposited fee will not be refunded except security dues.</p></li>
              <li class="list_margin" type=disc><p class="paragraph"></p> The fee will not be received in installments and the challan form of the selected candidate will be received from the Treasurer’s Office.</p></li>
          </ul>
        </div>
      </div>
    </div>
     

</div>
</div>
</div>
<!---------------------------------- Footer---------------------------------->
<?php include 'main_footer.php'; ?>
