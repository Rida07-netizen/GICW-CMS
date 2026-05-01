<?php
include 'main_header.php';
?>
    <link rel="stylesheet" href="main_css\ammara_style.css">

<!------------------------------------content---------------------------------->

<div class="container-fluid">
	<div class="row">
		<div class=" col-sm-3 ">
	<div class="abtlink" id="abtlink">
		<span class="about-heading">ADMISSIONS</span>
	<div class="list-group">
    <a href="Admission.php"  class="list-group-item list-group-item-action  list">ADMISSION NOTICE</a>
    <a href="Regulations.php"  class="list-group-item list-group-item-action list">REGULATIONS</a>
    <a href="MeritListMain.php"  class="list-group-item list-group-item-action list">MERIT LIST</a>
    <a href="Intermediate.php" style="background-color: rgb(2, 17, 59);" class="list-group-item list-group-item-action active list">INTERMEDIATE</a>
    <a href="Graduate.php"  class="list-group-item list-group-item-action list">GRADUATE</a>
    <a href="Prospectus.php" class="list-group-item list-group-item-action list">PROSPECTUS</a>
    <a href="FeeStructure.php" class="list-group-item list-group-item-action list">FEE STRUCTURE</a>
</div>
</div>
  </div>
  
	<div class="col-sm-9">
   <span class="about-heading" >INTERMEDIATE ADMISSIONS</span><br>
   <span class="about-heading-simple">SUBJECTS</span>
   <p class="paragraph">The division of subjects according to the degree offered by the Board is as follows:</p>
     <span id="accordion" class="myaccordion">
      <div class="card">
        <div class="card-header" id="headingFour">
          <h2 class="mb-0">
            <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;F.Sc
              <span class="fa-stack fa-sm">
                <i class="fas fa-circle fa-stack-2x"></i>
                <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
              </span>
            </button>
          </h2>
        </div>
        <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
          <!-- <div class="card-body">
          <h4 class="about-heading-simple"> <b>Compulsory Subject </b></h4>
           <br>
           Urdu, English, Pakistan Studies, Islamiat
            <ul>
              <li class="list_margin"type=disc><b>Pre-Medical Group:</b> Physics, Chemistry, Biology</li>
              <li class="list_margin"type=disc><b>Pre-Engineering Group:</b> Physics, Chemistry, Math</li>
            </ul>
          </div> -->
          <div class="card-body paragraph">
              <b>Compulsory Subjects:</b><br>
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Urdu, English, Pakistan Studies, Islamiat<br>
              <ul>
              <li class="list_margin"type=disc><b>Pre-Medical Group:</b> Physics, Chemistry, Biology</li>
              <li class="list_margin"type=disc><b>Pre-Engineering Group:</b> Physics, Chemistry, Math</li>
            </ul>
            </div>
        </div>
      </div>
      <div class="card">
        <div class="card-header" id="headingOne">
          <h2 class="mb-0">
            <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  INTERMEDIATE IN GENERAL SCIENCE
              <span class="fa-stack fa-sm">
                <i class="fas fa-circle fa-stack-2x"></i>
                <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
              </span>
            </button>
          </h2>
        </div>
        <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
        <div class="card-body paragraph">
              <b>Compulsory Subjects:</b><br>
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Urdu, English, Pakistan Studies, Islamiat<br>
             <b>Elective Subjects:</b><br>
             <b> Select one group from the following groups:</b>
              <b>1<sup>st</sup>group:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Physics, Maths, Computer Science<br>
              <b>2<sup>2nd</sup>group:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Statistics, Maths, Computer Science<br>
              <b>3<sup>3rd</sup>group:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Economics, Maths, Computer Science<br>
              <b>4<sup>th</sup>group:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Economics, Maths, Statistics<br>
             <b>Note:</b>
              Minimum 60% marks in matric (Science) in Mathematics are required for admission.<br>
              <b>Change of Subjects:</b><br>
              The students are allowed to change subjects within two weeks after commencement of classes.<br>
              <span class="about-heading-simple">Examinations</span><br>
              <b>B.A</b><br>
              <Ol type="1" class="list_margin">
                <li>A monthly test will be conducted.</li>
                <li>Atleast 75% attendance is compulsory to appear in final exam.</li>
                <li>It is mandatory to pass send-ups to qualify for final university exams.</li>
              </Ol>
              <span class="about-heading-simple">Class Attendance</span><br>
              <Ol type="1" class="list_margin">
                <li>A candidate with less than 75% of the attendance in lectures or practical work shall not be eligible to
                  sit for the exam and may be dropped from the course.</li>
                <li>If a student fails to attend any lecture during the first four weeks of the semester, her admision shall stand
                  cancelled.</li>
                <li>Lectures attendance in every individual subject will have to be upto the mark.(75%)</li>
                <li>Students should submit the Leave Application to the respective class incharge duly signed by the Medical
                  Officer of the District Headquarter Hospital.</li>
                <li>A class Incharge is authorised to grant 7 days leave. </li>
                <li>The leave application with medical certificate should clearly bear reason for taking leave, the number of days for which
                  leave is requested and duly signed by the Medical officer of the Disrtrict Headquarterof Hospital.</li>
                <li>Leave application during examination must be submitted to Controller of examination who is the sole authority to
                  accept or reject the application.</li>
              </Ol>
            </div>
        </div>
      </div>
      <div class="card">
        <div class="card-header" id="headingThree">
          <h2 class="mb-0">
            <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  INTERMEDIATE IN ARTS (F.A)
              <span class="fa-stack fa-2x">
                <i class="fas fa-circle fa-stack-2x"></i>
                <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
              </span>
            </button>
          </h2>
        </div>
        <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
          <div class="card-body">
            <ul>
              <li class="list_margin"type=disc>Humanities</li>
            </ul>
          </div>
        </div>
      </div>
    </span>
     <!--------------------------------------------------------->
     <span class="about-heading-simple">SEATS/REQUIREMENTS</span>
     <p class="paragraph">The division of the seats can be changed according to the Government policy</p>
       <span id="accordion1" class="myaccordion">
        <div class="card">
          <div class="card-header" id="headingFive">
            <h2 class="mb-0">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    OPEN MERIT SEATS
                <span class="fa-stack fa-2x">
                  <i class="fas fa-circle fa-stack-2x"></i>
                  <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
            </h2>
          </div>
          <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordion1">
            <div class="card-body">
            <span class="about-heading-simple">There are 1000 seats for F.A, F.SC. students</span>
              <ul>
                <li class="list_margin"type=disc>Science Medical/Non-Medical&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;250</li>
                <li class="list_margin"type=disc>General Science&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;150</li>
                <li class="list_margin"type=disc>Arts&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;600</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header" id="headingSix">
            <h2 class="mb-0">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Terms and Conditions for Admission to Intermediate
                <span class="fa-stack fa-2x">
                  <i class="fas fa-circle fa-stack-2x"></i>
                  <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
            </h2>
          </div>
          <div id="collapseSix" class="collapse" aria-labelledby="headingSix" data-parent="#accordion1">
            <div class="card-body">
                <p class=paragraph>The admission process starts with the dates advertised in the newspaper according to the policy
            of the Govt. of the Punjab. The merit list will be displayed on the college Notice Board and will also be uploaded on the college Website
            and the students have to submit college fee within given time otherwise admission would be cancelled. As per the policy of the Govt. of the Punjab, the students
            can also apply online on the <a href=www.ocas.punjab.gov.pk>www.ocas.punjab.gov.pk</a> for further details. The students seeking admissions should 
            apply on the prescribed forms which can be bought alongwith College Prospectus. The candidates will have to attach 
            the following documents with the application form: </p>
            <ul>
                <li class="list_margin" type=disc>Testimonials/Certificates of Board/Result Card of Matric(2 copies)</li>
  <li class="list_margin" type=disc>Passport size photos (04) with written name of candidate, father's name and session on the back of each photo.</li>
  <li class="list_margin" type=disc>Character certificate/ Provisional Certificate of school </li>
  <li class="list_margin" type=disc>Computerized National identity card of father</li>
  <li class="list_margin" type=disc>Mark clearly the class / quota / category in which the student falls for taking admission.</li>
  <li class="list_margin" type=disc>No Objection Certificate in case if Matric is passed from any board other than Faisalabad.</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header" id="headingSeven">
            <h2 class="mb-0">
              <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   RESERVED SEATS QUOTA
                <span class="fa-stack fa-2x">
                  <i class="fas fa-circle fa-stack-2x"></i>
                  <i class="fas fa-plus fa-stack-1x fa-inverse"></i>
                </span>
              </button>
            </h2>
          </div>
          <div id="collapseSeven" class="collapse" aria-labelledby="headingSeven" data-parent="#accordion1">
            <div class="card-body">
              <ul>
                In aacordance with the policy, limited seats are reserved for the following categories:
               <h6> <li class="list_margin"type=disc><b> Students with disabilities</b></li>
                <li class="list_margin" type=disc><b>Sports</b></li></h6>
                <b>NOTE:</b> The division of seats can be changed according to the Government policy.
              </ul>
              <ol type="1" >
              <span class="about-heading-simple"> <li class="list_margin" type=disc> Students with disabilities</li></span>
                <p class="paragraph">Applicants for admission to this category must submit a Medical Certificate and other relevant documents pertaining to their disability.</p>
                <span class="about-heading-simple"><li class="list_margin" type=disc>Sports</li></span>
                <p class="paragraph">Applicants who have won awards for participation in inter-school, district, provincial or national sports events can apply for these seats. Applicants must attach certificates indicating the same and will also be required to demonstrate on the field. Students admitted on sports basis will be allotted second shift.</p>
                
              </ol>
            </div>
          </div>
        </div>
        <h5>The decision of the admission committee is final and cannot be challenged.</h5>

       </span>
    
</div>
	
</div>
</div>
<!---------------------------------- Footer---------------------------------->
<?php include 'main_footer.php'; ?>
