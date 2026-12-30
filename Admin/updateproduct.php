<?php

include 'include/header.php';
include 'include/sidebar.php';
include 'include/topheader.php';
?>
<?php
$id= $_GET['ID'];
include 'sql/config.php';
$sql="SELECT * FROM product WHERE ID = '$id'";
$table= mysqli_query($conn , $sql);
$row= mysqli_fetch_array($table);
?>

<div class="container-fluid">
	<div class="row mt-5">
		<div class="col-12">
			<form action="sql/editproduct.php" method="POST" enctype="multipart/form-data">
			<div class="cardmenu">
				<h4 class="pt-2 pb-2 pl-3">Update Product</h4>
					<div class="line"></div>

					<div class="row ml-1 mt-3 mr-3">
						<div class="col-md-4 col-sm-12">
							<label>Product Name</label>
							<input type="text" name="fname" placeholder="Enter Product Name" class="form-control" value="<?php echo $row['ProductName'];?>">
						</div>

						<div class="col-md-4 col-sm-12">
							<label>Category</label>
							<input type="text" name="category" placeholder="Enter Product Category" class="form-control" value="<?php echo $row['Category'];?>">
						</div>

						<div class="col-md-4 col-sm-12">
							<label>Price</label>
							<input type="number" name="fprice" placeholder="Enter Product Price" class="form-control" value="<?php echo $row['Price'];?>">
						</div>

						<div class="col-md-4 col-sm-12 mt-3">
							<label>Discount</label>
							<input type="number" name="discount" placeholder="Enter Product Discount" class="form-control" value="<?php echo $row['Discount'];?>">
						</div>

						<div class="col-md-4 col-sm-12 mt-3">
							<label>Image</label>
							<input type="file" name="fimg" placeholder="Product Image" class="form-control" >
							<p>Old Image</p>
							<img src="image/<?php echo $row['IMG']?>" height="50px" width="50px"> 
						</div>

					</div>

					<div class="row ml-1 mr-3 mt-3">
						<div class="col-12">
							<label>Description</label>
							<textarea name="msg" class="form-control" placeholder="Enter Your Product Description"><?php echo $row['Description']?></textarea>
						</div>
					</div>
					<input type="hidden" name="ID" value="<?php echo $row['ID'];?>">
					<div class="row btn-area">
						<div class="col-md-4 col-sm-12">
							<input type="submit" name="edit" value="Update Now" class="btn btn ml-3 mt-5 pl-4 pr-4 pt-2 pb-2">
						</div>
					</div>	
			</div>
		</div>
	</div>
</div>


<style>
	.cardmenu{
		height: 460px;
		box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 3px 0px, rgba(0, 0, 0, 0.06) 0px 1px 2px 0px;
		width: 100%;
	}
	.cardmenu .line{
		height: 1px;
		background-color: #FFB200;
		width: 95%;
		margin-left: 15px;
	}
	.btn-area .btn{
		background-color: #FFB200;
		color: #fff;
		border-radius: 0px;
	}
</style>

<?php
include 'include/footer.php';
?>
