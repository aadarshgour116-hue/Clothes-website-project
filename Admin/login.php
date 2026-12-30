<?php 

session_start();

if(!empty($_SESSION['username'])){
	echo "<script>
			window.location = 'index.php';
	</script>";
	exit();
}

?>






<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin || Login</title>
	 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0-13/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" ></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<style>
	.main{
		height: 400px;
		box-shadow: rgba(0, 0, 0, 0.18) 0px 2px 4px;
	}
	form input[type="text"]{
		width: 90%;
	}
	form input[type="password"]{
		width: 90%;
	}
</style>
<body>

	<div class="container-fluid">
		<div class="row">
			<div class="col-md-4 col-sm-12"></div>
			<div class="col-md-4 col-sm-12 ">
				<div class="main mt-5">
					<h4 class="text-center pt-3">Admin Login</h4>

					<form action="" method="POST">
						<label class="pl-4 pt-4">Username</label>
						<input type="text" name="username" class="form-control ml-4" placeholder="Enter Username Name">

						<label class="pl-4 pt-4">Username</label>
						<input type="password" name="pass" class="form-control ml-4" placeholder="Enter Password Name">

						<input type="submit" name="submit" value="Submit" class="btn btn-warning ml-4 mt-4 pl-4 pr-4">
					</form>
				</div>
			</div>
			<div class="col-md-4 col-sm-12"></div>
		</div>
	</div>

</body>
</html>



<?php
if(isset($_POST['username'])){
    include 'sql/config.php';
    $sql= mysqli_query($conn, "SELECT * FROM admin WHERE username = '$_POST[username]' AND password = '$_POST[pass]'");

    if(mysqli_num_rows($sql)>0){
        $_SESSION['username']=$_POST['username'];
        header('location: index.php');
    }
    else{
        echo "<script>
        alert('Wrong Information Provided');
        </script>";
    }
}
?>