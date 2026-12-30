<?php

include 'config.php';

$id= $_GET['ID'];

$sql= "DELETE FROM form WHERE ID='$id'";

if(mysqli_query($conn , $sql)){
	echo "<script>
	alert('Data Successfully Deleted');
	window.location = 'http://localhost/Clothes website project/Admin/userdetailview.php';
		</script>";

	}else{
		echo "error" .mysqli_error($conn);
}
	
?>