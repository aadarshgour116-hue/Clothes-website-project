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
                <th>ID</th>
                <th>Name </th>
                <th>Email</th>
                <th>Clothes</th>
                <th>Address</th>
                <th>Payment Mode</th>
                 <th>Product</th>
                <th>Amount Paid</th>
                <th>Action</th>
            </tr>
        </thead>
       
        <tbody>

        	<?php

        		include 'sql/config.php';

        		$sql = "SELECT * FROM orders";
        		$i = 1;
        		$tb = mysqli_query($conn, $sql);
        		if(mysqli_num_rows($tb)>0){
        			while($row = mysqli_fetch_array($tb)){
        				?>

        				<tr>
		                <td><?php echo $row['ID']?></td>
		                <td><?php echo $row['Name']?></td>
		                <td><?php echo $row['Email']?></td>
		                <td><?php echo $row['clothes']?></td> 
		                <td><?php echo $row['address']?></td>
		                <td><?php echo $row['pmode']?></td>
		                <td><?php echo $row['products']?></td>
		                <td><?php echo $row['amount_paid']?></td>
		                <td>

		                	<a href="sql/orderdel.php?ID=<?php echo $row['ID'];?>"> <i class="fa-solid fa-trash"></i></a>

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
