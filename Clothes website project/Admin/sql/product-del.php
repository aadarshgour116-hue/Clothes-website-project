<?php

include 'config.php';

$id= $_GET['ID'];

$sql= "DELETE FROM product WHERE ID='$id'";

if(mysqli_query($conn , $sql)){
	echo "<script>
	alert('Data Successfully Deleted');
	window.location = 'http://localhost/Clothes website project/Admin/productlist.php';
		</script>";

	}else{
		echo "error" .mysqli_error($conn);
}
	
?>