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
                <th>Full Name</th>
                <th>Username</th>
                <th>Password</th>
                <th>Confirm Password</th>
                <th>E-Mail Address</th>
                <th>Phone Number</th>
                <th>Birth Dater</th>
                <th>Gender</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
       
        <tbody>

        	<?php

        		include 'sql/config.php';

        		$sql = "SELECT * FROM form";
        		$i = 1;
        		$tb = mysqli_query($conn, $sql);
        		if(mysqli_num_rows($tb)>0){
        			while($row = mysqli_fetch_array($tb)){
        				?>

        				<tr>
		                <td><?php echo $row['ID']?></td>
		                <td><?php echo $row['Full_Name']?></td>
		                <td><?php echo $row['Username']?></td>
		                <td><?php echo $row['Password']?></td>
		                <td><?php echo $row['Confirm_Password']?></td>
		               <td><?php echo $row['Email_Address']?></td>
		               <td><?php echo $row['Phone_Number']?></td>
		                <td><?php echo $row['Birth_Date']?></td>
		                <td><?php echo $row['gender']?></td>
		                <td><?php echo $row['Address']?></td>
		                <td>

		                	<a href="sql/userdel.php?ID=<?php echo $row['ID'];?>"> <i class="fa-solid fa-trash"></i></a>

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
