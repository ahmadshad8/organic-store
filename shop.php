<?php include 'navbar.php';

// Auto-update Dairy products to 'Not available' after 24 hours
$admin->cud("UPDATE products 
    INNER JOIN category ON category.ct_id = products.ct_id 
    SET p_status = 'Not available' 
    WHERE category.ct_name = 'Dairy' AND p_date < NOW() - INTERVAL 1 DAY", "updated");

 if (isset($_GET['ct_id'])) {

    $ctid = $_GET['ct_id'];
    $st2 = $admin->ret("SELECT * FROM `category` WHERE `ct_id`='$ctid'");
    $row2 = $st2->fetch(PDO::FETCH_ASSOC);
}?>





    <!--Offcanvas menu area end-->

    <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <h3>Shop</h3>
                        <ul>
                            <li><a href="index.php">home</a></li>
                            <li><a href="shop.php">Shop</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
    <!--breadcrumbs area end-->
    
    

    <!--shop  area start-->
    <div class="shop_area shop_reverse">
        <div class="container">
            <div class="row">
            <div class="col-lg-3 col-md-12">
    <!--sidebar widget start-->
    <aside class="sidebar_widget">
        <div class="widget_list widget_categories">
            <h2 style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleCategories()">
                Categories
                <span id="toggle-icon" style="font-size: 20px;">+</span>
            </h2>
            <ul id="category-list" style="display: none;">
                <?php
                $stmt = $admin->ret("SELECT * FROM `category` ");
                while ($Category = $stmt->fetch(PDO::FETCH_ASSOC)) {
                ?>
                    <li>
                        <a href="shop.php?ct_id=<?php echo $Category['ct_id']; ?>">
                            <?php echo $Category['ct_name']; ?>
                        </a>
                    </li>
                <?php } ?>
                <li>
                    <a href="shop.php">View All</a> 
                </li>
            </ul>
        </div>
    </aside>
    <!--sidebar widget end-->
</div>
                <div class="col-lg-9 col-md-12">
                    <!--shop wrapper start-->
                    <!--shop toolbar start-->
                    <div class="shop_title">
                        <h1 style="text-align:center;margin-top:-30px">Products</h1>
                    </div>
                  
                    
                   
                       
                       
                    </div>
                    <!--shop toolbar end-->

                     <div class="row shop_wrapper">
                     <?php
                        $stmt = $admin->ret("SELECT * FROM `products` ");
                        while ($products = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            ?>
                             <?php
                               if (isset($_GET['ct_id'])) {
                                $categoryCheck = $admin->ret("SELECT * FROM category WHERE ct_id='$ctid'");
                                $categoryInfo = $categoryCheck->fetch(PDO::FETCH_ASSOC);
                                if ($categoryInfo['ct_name'] === 'Dairy') {
                                    $stmt = $admin->ret("SELECT * FROM `products` 
                                        INNER JOIN `category` ON category.ct_id = products.ct_id 
                                        WHERE `p_status` = 'Available' AND products.ct_id='$ctid' 
                                        AND p_date >= NOW() - INTERVAL 1 DAY");
                                } else {
                                    $stmt = $admin->ret("SELECT * FROM `products` 
                                        INNER JOIN `category` ON category.ct_id = products.ct_id 
                                        WHERE `p_status` = 'Available' AND products.ct_id='$ctid'");
                                }
                            } else {
                                $stmt = $admin->ret("SELECT * FROM `products` 
                                    INNER JOIN `category` ON category.ct_id = products.ct_id 
                                    WHERE `p_status` = 'Available'");
                            }
                            

				
				while ($products = $stmt->fetch(PDO::FETCH_ASSOC)) {
						?>
                        <div class="col-lg-4 col-md-4 col-12 ">
                            <div class="single_product">
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.php?p_id=<?php echo $products['p_id']; ?>">
                                        <img src="./admin/controller/<?php echo $products['p_pic']; ?>"  alt="" style="height:450px;width:450px"></a>
                                  
                                    <div class="action_links">
                                        <ul>
                                        <?php if (isset($_SESSION['c_id'])) { ?>

                                            <li class="add_to_cart"><a href="./controller/cart.php?p_id=<?php echo $products['p_id']; ?>"
                                             title="add to cart"><i class="ion-bag"></i></a></li>
                                             <?php } else { ?>
                                                <li class="add_to_cart"><a href="login.php"
                                                title="add to cart"><i class="ion-bag"></i></a></li>
                                                <?php } ?>

                                            <li class="quick_view"><a href="product-details.php?p_id=<?php echo $products['p_id']; ?>"  title="Quick View"><i class="ion-eye"></i></a></li>
                                        </ul>
                                    </div>
                                </div>	
                                <div class="product_content grid_content">
                                    <div class="product_name">
                                        <h4><a href="product-details.php"><?php echo $products['p_name']; ?></a></h4>
                                    </div>
                                  
                                    <div class="price-container">
                                         <div class="price_box">
                                            <span class="current_price"><?php echo $products['p_price']; ?></span>
                                        </div>
                                       
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <?php }
                        }?>
                         
                    </div>

                    
                    <!--shop toolbar end-->
                    <!--shop wrapper end-->
                </div>
            </div>
        </div>
    </div>
    <!--shop  area end-->
    
  <!--footer area start-->
  <?php include 'footer.php';?>
  <script>
    function toggleCategories() {
        const list = document.getElementById("category-list");
        const icon = document.getElementById("toggle-icon");

        if (list.style.display === "none" || list.style.display === "") {
            list.style.display = "block";
            icon.textContent = "−"; // minus sign
        } else {
            list.style.display = "none";
            icon.textContent = "+"; // plus sign
        }
    }
</script>
