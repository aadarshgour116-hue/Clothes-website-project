<?php

include 'config.php';

$id= $_GET['ID'];

$sql= "DELETE FROM orders WHERE ID='$id'";

if(mysqli_query($conn , $sql)){
	echo "<script>
	alert('Data Successfully Deleted');
	window.location = 'http://localhost/Clothes website project/Admin/orderview.php';
		</script>";

	}else{
		echo "error" .mysqli_error($conn);
}
	
?>