<?php
include './config.php';
$admin = new Admin();

if (isset($_SESSION["c_id"])) {
    $cid = $_SESSION['c_id'];
    $st = $admin->ret("SELECT * FROM `customers` where `c_id` ='$cid'");
    $customer = $st->fetch(PDO::FETCH_ASSOC);
}

?>

<!doctype html>
<html class="no-js" lang="en">


<!-- Mirrored from htmldemo.net/alista/alista/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 01 Feb 2025 04:50:01 GMT -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Organic Store</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    
    <!-- CSS 
    ========================= -->

    <!-- Plugins CSS -->
    <link rel="stylesheet" href="assets/css/plugins.css">
    
    <!-- Main Style CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">



</head>

<body>

    <!--header area start-->
    <header class="header_area header_position">
        <!--header container start-->
        <div class="header_container sticky-header">
            <div class="container">
                <div class="header_container_inner  container_position">
                    <div class="logo">
                        <a href="index.php"><img src="" alt=""><h2 style="color:white">Organic Store</h2></a>
                    </div>
                    <div class="header_container_right">
    <div class="main_menu"> 
        <nav> 
            <ul>
                <li class="active"><a href="index.php"> home</a></li>
                <li class="mega_items"><a href="shop.php"> shop</a></li>

                <?php if (isset($_SESSION["c_id"])): ?>
                <li><a href="#"> My Activities</a>
                    <ul class="sub_menu pages">
                        <li><a href="view-orders.php">My Orders</a></li>
                        <li><a href="view-payments.php">My Payments</a></li>
                        <li><a href="view-feedback.php">My Feedback</a></li>
                    </ul>
                </li>
                <?php endif; ?>

                <li><a href="about.php"> about Us</a></li>
                <!-- <li><a href="contact.php"> Contact Us</a></li> -->
            </ul>  
        </nav> 
    </div>
    
    <div class="header_block_right">
        <ul>
            <li class="search_bar"><a href="javascript:void(0)"><i class="ion-ios-search-strong"></i></a> </li>
            <?php
// Fetch the count of cart items for the logged-in user
$cart_count = 0;
if (isset($cid)) {  // Ensure user is logged in
    $stmt = $admin->ret("SELECT COUNT(*) as count FROM `cart` WHERE `c_id` = '$cid'");
    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $cart_count = $row['count'];
    }
}
?>

<li class="mini_cart_wrapper">
    <a href="cart.php"><i class="ion-bag"></i> <span><?php echo $cart_count; ?></span></a>
</li>

            <!-- Login/Logout Button -->
            <li>
                <?php if (isset($_SESSION["c_id"])): ?>
                    <a href="./controller/logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </li>
        </ul>
    </div>
</div>


                </div>
            </div>
            <!--header container end-->
        </div>
    </header>
    <!--header area end-->

    <!--Header Sidebar-->
  
  <!--Header sidebar End-->  

    <!--search overlay-->
    
    <div class="dropdown_search">
    <div class="search_close_btn">
        <i class="ion-android-close btn-close"></i>
    </div>
    <div class="search_container">
        <form action="search.php" method="GET">
            <input name="query" placeholder="I’m shopping for..." type="text" required>
            <button type="submit"><i class="ion-ios-search-strong"></i></button>
        </form>
    </div>
</div>

    
    <!--search overlay end-->

    <!--Offcanvas menu area start-->
    
    <div class="off_canvars_overlay">
                
    </div>
    