<?php

$hostname = 'localhost';
$username = 'root';
$password = '';
$dbname =  'cart_system';


$conn = mysqli_connect($hostname , $username , $password, $dbname);

if(!$conn){
	echo "Error" .mysqli_error($conn);
}


?>