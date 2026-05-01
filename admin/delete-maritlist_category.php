<?php
include "config.php";
if( $_SESSION["user_role"] == '0'){
    header ("Location:{$hostname}/admin/post.php");
  }
$mlcat_id= $_GET['id'];

$sql ="DELETE FROM maritlist_category WHERE MaritLis_category_id = {$mlcat_id}";

if(mysqli_query($conn, $sql)){
    header ("Location:{$hostname}/admin/maritlist_category.php");
}else{
    echo "<p style='color:red; margin:10px 0;'>Can\'t Delete the User Record.</p>";
}
mysqli_close($conn);

?>