
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organic Store</title>
    <link rel="stylesheet" href="assets/css/styles.css">

</head>
<body>
    


   
   <!--Offcanvas menu area end-->
    <!--breadcrumbs area start-->
  
    <!--breadcrumbs area end-->
    
    
    <!-- customer login start -->
    <div class="customer_login">
        <div class="container">
            <div class="row">
               <!--login area start-->
              
                <!--login area start-->

                <!--register area start-->
                <div class="col-lg-6 col-md-6">
                    <div class="account_form register">
                        <h2>Register</h2>
                        <form action="./controller/login.php" method="post">
                        <p>   
                                <label>Name <span>*</span></label>
                                <input type="text" name="name" placeholder="Name" required>
                             </p>
                            <p>   
                                <label>Email address  <span>*</span></label>
                                <input type="email" name="email" placeholder="Email" required>
                             </p>
                             <p>   
                                <label>Passwords <span>*</span></label>
                                <input type="password" name="password" placeholder="Password" required>
                             </p>
                             <p>   
                                <label>Adddress <span>*</span></label>
                                <input type="text" name="address" placeholder="Address" required>
                             </p>
                             <p>   
                                <label>Phone <span>*</span></label>
                                <input type="tel" name="phone" placeholder="Phone" required pattern="[6-9]{1}[0-9]{9}" title="Please start with 6,7,8,9">
                             </p>
                            <div class="login_submit">
                            <button name="register" type="submit">Register</button>                       
                                </div><br>
                                <div class="" style="text-align: center;">
                            <a href="login.php" style=" color:white">Already have an account? Sign In</a>                       
                                </div>
                        </form>
                    </div>    
                </div>
                <!--register area end-->
            </div>
        </div>    
    </div>
    <!-- customer login end -->

    <!--footer area start-->
   
    <!--footer area end-->
<!-- JS
============================================ -->

<!-- Plugins JS -->
<script src="assets/js/plugins.js"></script>
    <script src="assets/js/owl.carousel.main.js"></script>
    <script src="assets/js/scrollup.main.js"></script>
    <script src="assets/js/jquery.countdown.main.js"></script>
    <script src="assets/js/jquery.ui.slider.js"></script>
    <script src="assets/js/jquery.nice.select.js"></script>
    <script src="assets/js/jquery.elevatezoom.js"></script>
    <script src="assets/js/imagesloaded.js"></script>
    <script src="assets/js/isotop.packaged.js"></script>

<!-- Main JS -->
<script src="assets/js/main.js"></script>



</body>


<!-- Mirrored from htmldemo.net/alista/alista/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 01 Feb 2025 04:51:44 GMT -->
</html>