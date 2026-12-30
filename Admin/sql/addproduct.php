
<?php
if (isset($_POST['addproduct'])) {
    include 'config.php';
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $fprice = mysqli_real_escape_string($conn, $_POST['fprice']);
    $discount = mysqli_real_escape_string($conn, $_POST['discount']);
    $msg = mysqli_real_escape_string($conn, $_POST['msg']);

    // Validate and upload image
    $fimg = $_FILES['fimg']['name'];
    $target_dir = '../image/';
    $target_file = $target_dir . basename($fimg);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $check = getimagesize($_FILES['fimg']['tmp_name']);

    if ($check !== false && in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
        if (move_uploaded_file($_FILES['fimg']['tmp_name'], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO product (ProductName, Category, Price, Discount, IMG, Description) VALUES ('$fname', '$category', '$fprice', '$discount', '$fimg', '$msg')");

            if ($stmt->execute()) {
                echo "<script>
                alert('Product Added Successfully');
                window.location = 'http://localhost/Clothes website project/Admin/add.php';
                </script>";
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error uploading file.";
        }
    } else {
        echo "File is not an image or unsupported file type.";
    }
    $conn->close();
}
?>
