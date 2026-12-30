<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart System</title>
    <!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>
<!--Get your code at fontawesome.com-->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.min.css' />
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css' />
<style>
img {
  border-radius: 50%;
}
.checked {
  color: orange;
}
div.container {
  text-align: center;
}
.psize {
  width: 60px;
  height: 30px;
  border: 1px solid #ff5e00;
  color: #000;
  text-align: center;
  margin: 0 10px;
  cursor: pointer;
}

</style>
</head>
<body>
<nav class="navbar navbar-expand-md bg-light navbar-light">
  <!-- Brand -->
  <img src="perfect1.png" height="50" width="50"><a class="navbar-brand" href="index.php">Perfect fit</a>

  <!-- Toggler/collapsibe Button -->
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>
  
  <!-- Navbar links -->
  <div class="collapse navbar-collapse" id="collapsibleNavbar">
    <ul class="navbar-nav ml-auto">
    <li class="nav-item">
        <a class="nav-link active" href="login.php">Login</a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="index1.html">Perfect Fit</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="category.html">Category</a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="index.php">Products</a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="blog.html">Blog</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="checkout.php">Checkout</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="logout.php">Logout</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="cart.php"><i class="fa fa-shopping-cart"></i> <span id="cart-item"class="badge badge-danger"></span></a>
      </li>
    </ul>
  </div>
</nav> 
<div class="container">
<h2>WOMAN PRODUCTS</h2>
            </div>

<div class="container">
    <div id="message" ></div>
    <div class="row mt-2 pd-3">
      <?php
          include 'config.php';
          $stmt = $conn->prepare("SELECT * FROM Womancategory");
          $stmt->execute();
          $result = $stmt->get_result();
          while($row = $result->fetch_assoc()):
        ?>
        <div class="col-sm-6 col-mdj-4 col-lg-3 mb-2" >
            <div class="card-deck">
                <div class="card p-2 border-secondary mb-2">
                    <img src="<?= $row['Product_Image'] ?>" class="card-img-top" height="250">
                    <div class="card-body p-1">
                        <h4 class="card-title text-center text-info"><?= $row['Product_Name'] ?></h4>
                       
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star"></span>
                        <span class="fa fa-star"></span>
                        <h5 class="card-text text-center text-danger"><i class="fa fa-rupee"></i>&nbsp;<?= number_format($row['Product_Price'],2) ?>/-</h5>
                    </div>
                  
                    <div class="card-footer p-1">
                        <form action="" class="form-submit">
                            <input type="hidden" class="pid" value="<?= $row['ID']  ?>" >
                            <input type="hidden" class="pname" value="<?= $row['Product_Name']  ?>" >
                            <input type="hidden" class="pprice" value="<?= $row['Product_Price']  ?>" >
                            <input type="hidden" class="pimage" value="<?= $row['Product_Image']  ?>" >
                            <input type="hidden" class="pcode" value="<?= $row['Product_Code']  ?>" >
                            <button class="btn btn-info btn-block addItemBtn"><i class="fa fa-cart-plus">&nbsp; &nbsp;</i>Add to Cart</button>
                        </form>
                </div>
                </div>
            </div>
        </div>
      <?php endwhile; ?>
    </div>
</div>
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js'></script>


<script type="text/javascript">
      $(document).ready(function(){
    $(".addItemBtn").click(function(e){
        e.preventDefault();
        var $form = $(this).closest(".form-submit");
        var pid = $form.find(".pid").val();
        var pname = $form.find(".pname").val(); 
        var pprice = $form.find(".pprice").val(); 
        var pimage = $form.find(".pimage").val(); 
        var pcode = $form.find(".pcode").val();  

        $.ajax({
            url: 'action.php',
            method: 'post',
            data: {
                pid: pid,
                pname: pname,
                pprice: pprice,
                pimage: pimage,
                pcode: pcode
            },
            success:function(response){
                $("#message").html(response);
                load_cart_item_number();
            },
        });
    });

    load_cart_item_number();

    function load_cart_item_number(){
        $.ajax({
            url: 'action.php',
            data: {cartItem:"cart_item"},
            success: function(response){
                $("#cart-item").html(response);
            }
        });
    }
});

    
</script>
</body>
</html>