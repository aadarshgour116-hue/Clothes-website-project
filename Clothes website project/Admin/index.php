<?php 

session_start();

if(empty($_SESSION['username'])){
	echo "<script>
			window.location = 'login.php';
	</script>";
	exit();
}

?>
<?php

include 'include/header.php';
include 'include/sidebar.php';
include 'include/topheader.php';
?>


<h4 class="pt-5">Category</h4><hr>
<div class="contianer-fluid">
	<div class="row mt-3">
		<div class="col-md-2 col-sm-12">
			<div class="cardmenu">
				<center>
				<img src="image/category-img/img-2.jpeg" alt="..." height="50px" width="50px">
					<p>Men's</p>
				</center>
			</div>
		</div>
		<div class="col-md-2 col-sm-12">
			<div class="cardmenu">
				<center>
					<img src="image/category-img/img-1.jpeg" alt="..." height="50px" width="50px">
					<p>Women's</p>
				</center>
			</div>
		</div>
		
		
		
	</div>
</div>




<?php
include 'include/footer.php';

?>

<style type="text/css">
	.cardmenu{
		height: 150px;
		background-color: #fff;
		box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
		border-radius: 10px;
	}
	.cardmenu img{
		margin-top: 35px!important;
		margin: auto;
		border-radius: 40px;
	}
</style>