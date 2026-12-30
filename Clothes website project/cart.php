<?php
  session_start();
  if(!isset($_SESSION['Username'])){
    header("location: userlog.php");
  }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Cart</title>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.min.css' />
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css' />
  <style>
    img {
  border-radius: 50%;
}
  </style>
</head>

<body>
  <script>
    </script>
  <nav class="navbar navbar-expand-md bg-dark navbar-dark">
    <!-- Brand -->
    <img src="perfect1.png" height="100" width="100"><a class="navbar-brand" href="index.php">Perfect fit</a>
    <!-- Toggler/collapsibe Button -->
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <!-- Navbar links -->
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
    <ul class="navbar-nav ml-auto">
    <?php
          
             if(!isset($_SESSION['Username'])){
                echo ' <li><a href="userlog.php">Login</a></li>';
                }else{
                echo ' <li><a href="userlogout.php">Logout</a></li>';
                }
              ?>&nbsp;&nbsp;

      <li class="nav-item">
        <a class="nav-link active" href="index1.php">Perfect Fit</a>
      </li>&nbsp;&nbsp;
      <li class="nav-item">
        <a class="nav-link" href="category.html">Category</a>
      </li>&nbsp;&nbsp;
      <li class="nav-item">
        <a class="nav-link active" href="index.php">Products</a>
      </li>&nbsp;&nbsp;
      <li class="nav-item">
        <a class="nav-link active" href="blog.html">Blog</a>
      </li>&nbsp;&nbsp;
      <li class="nav-item">
        <a class="nav-link" href="checkout.php">Checkout</a>
      </li>&nbsp;&nbsp;
      <li class="nav-item">
        <a class="nav-link" href="userlogout.php">Logout</a>
      </li>&nbsp;&nbsp;
      <li class="nav-item">
        <a class="nav-link" href="cart.php"><i class="fa fa-shopping-cart"></i> <span id="cart-item"class="badge badge-danger"></span></a>
      </li>&nbsp;&nbsp;
    </ul>
    </div>
  </nav>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div style="display:<?php if (isset($_SESSION['showAlert'])) {
  echo $_SESSION['showAlert'];
} else {
  echo 'none';
} unset($_SESSION['showAlert']); ?>" class="alert alert-success alert-dismissible mt-3">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong><?php if (isset($_SESSION['message'])) {
  echo $_SESSION['message'];
} unset($_SESSION['showAlert']); ?></strong>
        </div>
        <div class="table-responsive mt-2">
          <table class="table table-bordered table-striped text-center">
            <thead>
              <tr>
                <td colspan="7">
                  <h4 class="text-center text-info m-0">Products in your cart!</h4>
                </td>
              </tr>
              <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>
                  <a href="action.php?clear=all" class="badge-danger badge p-1" onclick="return confirm('Are you sure want to clear your cart?');"><i class="fas fa-trash"></i>&nbsp;&nbsp;Clear Cart</a>
                </th>
              </tr>
            </thead>
            <tbody>
              <?php
                require 'config.php';
                $stmt = $conn->prepare('SELECT * FROM cart');
                $stmt->execute();
                $result = $stmt->get_result();
                $grand_total = 0;
                while ($row = $result->fetch_assoc()):
              ?>
              <tr>
                <td><?= $row['ID'] ?></td>
                <input type="hidden" class="pid" value="<?= $row['ID'] ?>">
                <td><img src="<?= $row['Product_Image'] ?>" width="50"></td>
                <td><?= $row['Product_Name'] ?></td>
                <td>
                  <i class="fa fa-rupee-sign"></i>&nbsp;&nbsp;<?= number_format($row['Product_Price'],2); ?>
                </td>
                <input type="hidden" class="pprice" value="<?= $row['Product_Price'] ?>">
                <td>
                  <input type="number" class="form-control itemQty" value="<?= $row['Qty'] ?>" style="width:75px;">
                </td>
                <td><i class="fa fa-rupee-sign"></i>&nbsp;&nbsp;<?= number_format($row['Total_Price'],2); ?></td>
                <td>
                  <a href="action.php?remove=<?= $row['ID'] ?>" class="text-danger lead" onclick="return confirm('Are you sure want to remove this item?');"><i class="fa fa-trash-alt"></i></a>
                </td>
              </tr>
              <?php $grand_total += $row['Total_Price']; ?>
              <?php endwhile; ?>
              <tr>
                <td colspan="3">
                  <a href="index.php" class="btn btn-success"><i class="fa fa-cart-plus"></i>&nbsp;&nbsp;Continue
                    Shopping</a>
                </td>
                <td colspan="2"><b>Grand Total</b></td>
                <td><b><i class="fa fa-rupee-sign"></i>&nbsp;&nbsp;<?= number_format($grand_total,2); ?></b></td>
                <td>
                  <a href="checkout.php" class="btn btn-info <?= ($grand_total > 1) ? '' : 'disabled'; ?>"><i class="fa fa-credit-card"></i>&nbsp;&nbsp;Checkout</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js'></script>

  <script type="text/javascript">
$(document).ready(function() {
  // Change the item quantity
  $(".itemQty").on('change', function() {
    var $el = $(this).closest('tr');
    var pid = $el.find(".pid").val();
    var pprice = $el.find(".pprice").val();
    var qty = $el.find(".itemQty").val();

    // Send AJAX request to update quantity and total price
    $.ajax({
      url: 'action.php',
      method: 'post',
      data: {
        qty: qty,
        pid: pid,
        pprice: pprice
      },
      success: function(response) {
        if (response === 'success') {
          // Update the total price displayed on the page
          
          var totalPrice = (qty * pprice).toFixed(2);
          $el.find(".totalPrice").text(totalPrice);
        } else {
          console.error('Failed to update quantity and total price.');
        }
      },
      error: function(xhr, status, error) {
        console.error('AJAX request failed: ' + status + ', ' + error);
      }
    });
  });

  // Load total no. of items added in the cart and display in the navbar
  load_cart_item_number();

  function load_cart_item_number() {
    $.ajax({
      url: 'action.php',
      method: 'get',
      data: {
        cartItem: "cart_item"
      },
      success: function(response) {
        $("#cart-item").html(response);
      },
      error: function(xhr, status, error) {
        console.error('AJAX request failed: ' + status + ', ' + error);
      }
    });
  }
});
</script>

  <script type="text/javascript">
   
  </script>
</body>

</html>
