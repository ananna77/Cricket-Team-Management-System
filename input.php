
 <?php 
include('connect.php');
if(isset($_POST["sub"])){


$name=$_POST['name'];
$email=$_POST['email'];
$user=$_POST['uname'];
$pass=$_POST['psw'];

//INSERT INTO `logins`(`name`, `email`, `user_name`, `password`)
// VALUES ('[value-1]','[value-2]','[value-3]','[value-4]')
 $insert_query= "INSERT INTO `logins`(`name`, `email`, 
 `user_name`, `password`) values( '$name',
  '$email','$user','$pass')";
$result= mysqli_query($conn,$insert_query);
if($result){
    header("Location: input_message.html");
 
    exit;;
} 
else{   
    echo "Failed!";
}
}
?>
