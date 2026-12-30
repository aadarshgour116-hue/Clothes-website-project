<?php
if(isset($_POST['edit'])){

    include 'config.php';

    $id = mysqli_real_escape_string($conn, $_POST['ID']);
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $fprice = mysqli_real_escape_string($conn, $_POST['fprice']);
    $discount = mysqli_real_escape_string($conn, $_POST['discount']);
    $msg = mysqli_real_escape_string($conn, $_POST['msg']);

    // Handle file upload
    if(isset($_FILES['fimg']) && $_FILES['fimg']['error'] == 0){
        $fimg = $_FILES['fimg']['name'];
        move_uploaded_file($_FILES['fimg']['tmp_name'], '../image/' . $fimg);
    } else {
        $fimg = ''; // Handle the case where no new image is uploaded
    }

    $sql = "UPDATE product SET ProductName='$fname', Category='$category', Price='$fprice', Discount='$discount', IMG='$fimg', Description='$msg' WHERE ID='$id'";

    if(mysqli_query($conn, $sql)){
        echo "<script>
                alert('Update Successfully');
                window.location = 'http://localhost/Clothes website project/Admin/productlist.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
