<?php

    if(isset($_POST['update'])){
        
    include "connect.php";

    $id=$_POST['id'];
    $type= $_POST['type'];
    $title= $_POST['title'];
    $university= $_POST['university'];
    $semester= $_POST['semester'];
    
        
        
        

        $c_update="update facultycourses  set type='$type', 	title='$title',university='$university',semester='$semester' 
        WHERE id='$id'";

    $run_update=mysqli_query($con,$c_update);

    if($run_update){

        echo"<script>alert('Your Account has been Updated successfully, Thanks')</script>";
                echo"<script>window.open('get_course.php','_self')</script>";   
    }
  }
?>







