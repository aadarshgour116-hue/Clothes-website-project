<?php
  require 'config.php';

  if(isset($_POST['pid'])){
    $pid = $_POST['pid'];
    $pname = $_POST['pname'];
    $pprice = $_POST['pprice'];
    $pimage = $_POST['pimage'];
    $pcode = $_POST['pcode'];
    $pqty = 1;

    $stmt = $conn->prepare("SELECT Product_Code FROM cart WHERE Product_Code=?");
    $stmt->bind_param("s",$pcode);
    $stmt->execute();
    $res = $stmt->get_result();
    $code = null;
    if($res -> num_rows > 0){
      while($r = $res->fetch_assoc()){
        $code = $r['Product_Code'];
      }
    }
    
    if(!$code){
    $query = $conn->prepare("INSERT INTO cart(Product_Name,Product_Price,Product_Image,Qty,Total_Price,Product_Code) VALUES (?,?,?,?,?,?)");
    $query->bind_param("sssiss" ,$pname,$pprice,$pimage,$pqty,$pprice,$pcode);
    $query->execute();
    

    echo '<div class="alert alert-success alert-dismissible mt-2">
           <button type="button" class="close" data-dismiss="alert">&times;</button>
           <strong>Item added to your cart!</strong> Indicates a successful or positive action.
          </div>';
    }
    else{
        echo '<div class="alert alert-success alert-dismissible mt-2">
           <button type="button" class="close" data-dismiss="alert">&times;</button>
           <strong>Item already</strong> Indicates a successful or positive action.
          </div>';

    }

  }

  if (isset($_GET['cartItem']) && isset($_GET['cartItem']) == 'cart-item') {
    $stmt = $conn->prepare("SELECT * FROM cart");
    $stmt->execute();
    $stmt->store_result();
    $rows = $stmt->num_rows;

    echo $rows;
  }

//Remove single items from cart
  if (isset($_GET["remove"])) {
    $id = $_GET["remove"];
    
    $stmt = $conn->prepare('DELETE FROM cart WHERE id=?');
    $stmt->bind_param('i',$id);
    $stmt->execute();

    $_SESSION['showAlert'] = 'block';
    $_SESSION['message'] = 'Item removed from the cart';
    header('location:cart.php');
}
	
//Remove all items at once from cart
if (isset($_GET['clear'])){
  $stmt = $conn->prepare('DELETE FROM cart');
  
  $_SESSION['showAlert'] = 'block';
    $_SESSION['message'] = ' All Item removed from the cart';
    header('location:cart.php');
}

//set total price of the product in the cart table
if (isset($_POST['qty'])) {
  $qty = $_POST['qty'];
  $pid = $_POST['pid'];
  $ppirce = $_POST['pprice'];

  $tprice = $qty * $ppirce;

  $stmt = $conn->prepare('UPDATE cart SET Qty=?, Total_Price=? WHERE ID=?');
  $stmt->bind_param('isi', $qty, $tprice, $pid);
  $stmt->execute();
  echo 'success'; // Return success response

}

if (isset($_POST['action']) && $_POST['action'] == 'order') {
  // Retrieve order details from POST data
  $name = $_POST['Name'];
  $email = $_POST['Email'];
  $phone = $_POST['phone'];
  $products = $_POST['products'];
  $grand_total = $_POST['grand_total'];
  $address = $_POST['address'];
  $pmode = $_POST['pmode'];

  // Prepare and execute INSERT query to store order details in the database
  
  $stmt = $conn->prepare('INSERT INTO orders(`Name`, `Email`, `clothes`, `address`, `pmode`, `products`, `amount_paid`) VALUES(?,?,?,?,?,?,?)');
  $stmt->bind_param('sssssss', $name, $email, $phone, $address, $pmode, $products, $grand_total);
  $stmt->execute();

  // Prepare and execute DELETE query to clear the cart after placing the order
  $stmt2 = $conn->prepare('DELETE FROM cart');
  $stmt2->execute();

  // Build response HTML to display order confirmation message
  $data = '<div class="text-center">
             <h1 class="display-4 mt-2 text-danger">Thank You!</h1>
             <h2 class="text-success">Your Order Placed Successfully!</h2>
             <h4 class="bg-danger text-light rounded p-2">Items Purchased : '. $products .'</h4>
             <h4>Your Name : '. $name .'</h4>
             <h4>Your E-mail : '. $email .'</h4>
             <h4>Your Phone : '. $phone .'</h4>
             <h4>Your Total Amount Paid : '. number_format($grand_total,2) .'</h4>
             <h4>Your Payment Mode : '. $pmode .'</h4>
           </div>';

  // Output the response HTML
  echo $data;
}

?>
