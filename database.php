<?php 
include('connect.php');
if(isset($_POST["sub"])){

$p_id=$_POST['id'];
//echo ''.$c_id.'';
$p_name=$_POST['fname'];
$p_ag=$_POST['ag'];
$c_ity=$_POST['nation'];
$p_deg=$_POST['degree'];
$p_inst=$_POST['inst'];
$p_year=$_POST['pass'];
$p_add=$_POST['add'];
$p_mail=$_POST['em'];
$p_phn=$_POST['ph'];
$p_suc=$_POST['suc'];
 $insert_query= "INSERT INTO `player`(`Player_Id`, `Player_Name`, 
 `Age`, `Nationality`, `Degree`, `Institute`, `Passing_Year`, 
 `Address`, `Email`, `Phone`, `Success`) values( '$p_id',
  '$p_name','$p_ag','$c_ity','$p_deg',
  '$p_inst', '$p_year','$p_add','$p_mail','$p_phn'
  ,'$p_suc')";
$result= mysqli_query($conn,$insert_query);
if($result){
    header("Location: Thank_Message.html");
 
    exit;;
} 
else{   
    echo "Failed!";
}
}
?>