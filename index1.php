<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PERFECT FIT</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <header>
        <div class="nav-container">
            <div class="logo">
                <a href="index1.php"><img src="image/perfect1.png"></a>

            </div>
            <div class="hamburger">
                <div class="line"></div>
                <div class="line"></div>
                <div class="line"></div>
            </div>
            <nav class="nav-bar">
                <ul>
                <?php
                    session_start();
                    if(!isset($_SESSION['Username'])){
                        echo ' <li><a href="userlog.php">Login</a></li>';
                    }else{
                        echo ' <li><a href="userlogout.php">Logout</a></li>';
                    }
                    ?>
                   
                    <li><a href="#" class="active">Perfect Fit</a></li>
                    <li><a href="category.html" class="#category">Category</a></li>
                    <li><a href="index.php" class="#products">Products</a></li>
                    <li><a href="blog.html" class="#blog">Blog</a></li>
                    <li><a href="checkout.php" class="#checkout">Checkout</a></li>
                    <li><a  href="cart.php"><i class="fa fa-shopping-cart"></i> <span id="cart-item" class="badge badge-danger"></span></a></li>
                </ul>
            </nav>
            

        </div>
    </header>
    <div class="content">
        <div class="content-box">
            <h2>Get up to 45% <br> off new products</h2>
            <label>The biggest sale of the year is at <span>Perfect fit Clothes</span></label> <br>
            <a href="index.php">Shop Now <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="category" id="category">
        <div class="category-title">
            <h2>Perfect Fit Clothes</h2>
        </div>
        <div class="category-box">
            <div class="box woman-box">
                <div class="box-content b2">
                    <h3>Most popular styles</h3>
                    <label>Woman</label>
                    <a href="womancategory.php">Go Here</a>
                </div>
                <img src="image/category-img/img-1.jpeg">
            </div>
            <div class="box man-box">
                <div class="box-content">
                    <h3>New Arrival Trend's</h3>
                    <label>Men's</label>
                    <a href="mencategory.php">Go Here</a>
                </div>
                <img src="image/category-img/img-2.jpeg">
            </div>
        </div>
    </div>
        </div>
    </div>
    <div class="discount-news" id="news">
        <div class="discount-news-box">
            <div class="discount-news-content">
                <p>50% discount on all products for the <br> new year</p>
                <div class="time">
                    <label>15 <span>:</span></label> <!--Day-->
                    <label>12 <span>:</span></label> <!--Hours-->
                    <label>56 <span>:</span></label> <!--Minute-->
                    <label>02</label> <!--Second-->
                </div>
            </div>
            <div class="discount-news-image">
                <img src="image/discount-news/discount1.jpeg">
            </div>
        </div>
    </div>
    <div class="our-services">
        <div class="our-services-box">
            <div class="our-services-item">
                <div class="our-services-icon">
                    <i class="fa-regular fa-user"></i>
                </div>
                <div class="our-services-body">
                    <h3>24/7 Customer Review</h3>
                  <label>Supports 24/7</label>  
                </div>
            </div>
            <div class="our-services-item">
                <div class="our-services-icon">
                    <i class="fa-regular fa-credit-card"></i>
                </div>
                <div class="our-services-body">
                    <h3>Secure Payment</h3>
                  <label>Provides security</label>  
                </div>
            </div>
            <div class="our-services-item">
                <div class="our-services-icon">
                    <i class="fa-solid fa-rupee-sign"></i>
                </div>
                <div class="our-services-body">
                    <h3>Return Policy</h3>
                  <label>If item is defective.Return guarantee is available</label>  
                </div>
            </div>
        </div>
    </div>
    <div class="footer">
        <div class="footer-box">
            <div class="footer-i f1">
                <h4>Contact</h4>
                <label>Street: Sanjay Nagar Sector 'A'</label><br>
                <label>City: Bhopal</label><br>
                <label>State: Madhya Pradesh</label><br>
                <label>Zip Code: 462001</label><br>
                <label>Phone Number: 9954678434</label><br>
                <label>Mobile Number: 6245785608</label><br>
            </div>
                <div class="footer-i f2">
                    <h4>Visit Us</h4>
                    <label>Getting Here</label><br>
                    <label>Our Supporters</label><br>
                    <label>Seating Charts</label><br>
                    <label>Staff Directory</label><br>
                    <label>Current Season</label><br>
                    <label>Donor Events</label><br>
                </div>
                <div class="footer-i f3">
                    <h4>Recent Posts</h4>
                    <label>Breaking Down Barriers</label><br>
                    <label>A Celebration of Success</label><br>
                    <label>A World of Opportunities</label><br>
                    
                </div>
                <div class="footer-i f4">
                    <h4>Perfect Fit Clothes</h4>
                   <label>Online Fashion Store is a virtual marketplace that offers a wide variety of clothing and other fashion items for purchase. With the rise of e-commerce and the increasing popularity of on- line shopping, more and more consumers are turning to online fashion stores to purchase the latest styles and trends</label>
                 <input type="text" placeholder="Email Address">
                 <button><i class="fa-solid fa-share"></i></button> 
                 <div class="social-media">
                    <a href="https://www.instagram.com/"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.youtube.com/"><i class="fa-brands fa-youtube"></i></a>
                    <a href="https://www.fa-linkedin.com/"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://www.fa-twitter.com/"><i class="fa-brands fa-twitter"></i></a>
                    <a href="https://www.facebook.com/"><i class="fa-brands fa-facebook"></i></a>
                 </div>  
                </div>
        </div>
    </div>
    <script src="script.js"></script>
    
</body>
</html>