<?php
include 'connect.php';


$name = $_POST['name'];
$email= $_POST['email'];
$password= $_POST['password'];

//echo "$name with password  $password has sent this request:$request";
$sql= "INSERT INTO customer(name,email,password) VALUES('$name','$email','$password')";

if(mysqli_query($connect,$sql)) {
    echo "data has been received";
}




?>