<?php include 'navbar.php';
$pid = $_GET['p_id'];
$st2 = $admin->ret("SELECT * FROM `products` INNER JOIN `category` ON category.ct_id = products.ct_id WHERE `p_id`='$pid'");
$products = $st2->fetch(PDO::FETCH_ASSOC);
$ctid = $products['ct_id'];
$pid = $products['p_id'];
?>    <!--Offcanvas menu area end-->

    <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content"><br><br>
                        <ul>
                            <li><a href="index.php">home</a></li>
                            <li style="color:white"><?php echo $products['p_name']; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
    <!--breadcrumbs area end-->
    
    <div class="product_container">
        <div class="container">
            <div class="product_container_inner mb-60">
                <!--product details start-->
                <div class="product_details mb-60">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                           <div class="product-details-tab">
                                <div id="" class=" ">
                                    <a href="#">
                                        <img id="" src="./admin/controller/<?php echo $products['p_pic']; ?>" alt="big-1">
                                    </a>
                                </div>
                               
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="product_d_right">
                               <form action="#">

                                    <h1><?php echo $products['p_name']; ?></h1>
                                  
                                  
                                    <div class="price_box">
                                        <span class="current_price"><?php echo $products['p_price']; ?></span>

                                    </div>
                                    <div class="product_desc">
                                        <p><?php echo $products['p_caption']; ?></p>
                                    </div>
                                    
                                    <div class="product_variant quantity">
                                        <label>quantity</label>
                                        <input min="0" max="100" value="1" type="text" readonly>
                                    </div><br>
                                    <div class="">
                                        <ul>
                                        <?php if (isset($_SESSION['c_id'])) { ?>

                                           <a href="./controller/cart.php?p_id=<?php echo $products['p_id']; ?>"
                                             title="add to cart" style="border:3px solid green;background-color:green;
                                             color:white;padding:9px">Add To Cart</a>
                                             <?php } else { ?>
                                                <a href="login.php"
                                                title="add to cart" style="border:3px solid green;background-color:green;
                                             color:white;padding:9px">Add To Cart</a>
                                                <?php } ?>

                                        </ul>
                                    </div><br><br>
                                    <div class="product_meta">
                                        <span>Category: <a href="#"><?php echo $products['ct_name']; ?></a></span>
                                    </div>

                                </form>
                                <div class="priduct_social">
                                    <ul>
                                        <li><a class="facebook" href="#" title="facebook"><i class="fa fa-facebook"></i> Like</a></li>           
                                        <li><a class="twitter" href="#" title="twitter"><i class="fa fa-twitter"></i> tweet</a></li>           
                                        <li><a class="pinterest" href="#" title="pinterest"><i class="fa fa-pinterest"></i> save</a></li>           
                                        <li><a class="google-plus" href="#" title="google +"><i class="fa fa-google-plus"></i> share</a></li>        
                                        <li><a class="linkedin" href="#" title="linkedin"><i class="fa fa-linkedin"></i> linked</a></li>        
                                    </ul>      
                                </div>

                            </div>
                        </div>
                    </div>  
                </div>
                <!--product details end-->

                <!--product info start-->
              
                <!--product info end-->
            </div>
            <!--product area start-->
         <?php include 'footer.php';?>