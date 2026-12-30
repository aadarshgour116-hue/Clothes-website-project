<?php

include 'include/header.php';
include 'include/sidebar.php';
include 'include/topheader.php';
?>


<style>
	.main{
		height: 550px;
		background-color: #fff;
		border-left: 2px solid #eee;
	}
</style>
<div class="contianer-fluid  mt-5">
	<div class="row main">
		<div class="col-12 mt-3">
			<table id="example" class="display" cellspacing="0" width="100%">
        <thead>          
          <tr>
                <th>Sno.</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Discount</th>
                <th>Image</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
       
        <tbody>

        	<?php

        		include 'sql/config.php';

        		$sql = "SELECT * FROM product";
        		$i = 1;
        		$tb = mysqli_query($conn, $sql);
        		if(mysqli_num_rows($tb)>0){
        			while($row = mysqli_fetch_array($tb)){
        				?>

        				<tr>
		                <td><?php echo $row['ID']?></td>
		                <td><?php echo $row['ProductName']?></td>
		                <td><?php echo $row['Category']?></td>
		                <td><?php echo $row['Price']?></td>
		                <td><?php echo $row['Discount']?></td>
		                <td><img src="image/<?php echo $row['IMG']?>" height="50px" width="50px"></td>
		                <td><?php echo $row['Description']?></td>
		                <td>
		                	<a href="updateproduct.php?ID=<?php echo $row['ID'];?>"> <i class="fa-regular fa-pen-to-square"></i></a>

		                	<a href="sql/product-del.php?ID=<?php echo $row['ID'];?>"> <i class="fa-solid fa-trash"></i></a>

		                </td>
		            </tr>

		            <?php
		            $i++;
        			}
        		}



        	?>
           
        </tbody>
    </table>

		</div>
	</div>
</div>



<?php
include 'include/footer.php';

?>
