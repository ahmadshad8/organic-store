<?php include 'navbar.php';?>
    <!--Offcanvas menu area end-->
    
    <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12"><br><br>
                    <div class="breadcrumb_content">
                        <ul>
                            <li><a href="index.php">home</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
    <!--breadcrumbs area end-->
    
    
    <!-- my account start  -->
    <section class="main_content_area">
        <div class="container">   
            <div class="account_dashboard">
                <div class="row">
                  
                    <div class="col-sm-12 col-md-9 col-lg-9">
                        <!-- Tab panes -->
                        <div class="tab-content dashboard_content">
                            
                            <div >
                                <h3>Orders</h3>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Total</th>

                                                <th>Quantity</th>

                                                <th>Status</th>

                                                <th>Actions</th>	 	 	 	
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                        $grandtotal = 0;
                        $total = 0;
                        $num = 0;
                        $st = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.p_id=orders.p_id WHERE `c_id`='$cid' GROUP BY `o_no` ORDER BY `o_id` DESC");
                        $num = $st->rowCount();
                        if ($num > 0) {
                            while ($order = $st->fetch(PDO::FETCH_ASSOC)) {
                                $orkey = $order['o_no'];
                        ?>
                                            <tr>
                                                <td><?php echo $order['o_date']; ?></td>
                                                <td><?php echo $order['p_name']; ?></td>
                                                <td><?php
                                        $total = 0;
                                        $stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.p_id=orders.p_id INNER JOIN `customers` ON customers.c_id=orders.c_id WHERE `o_no`='$orkey'");
                                        while ($or = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            $total = $total + $or['o_total'];
                                        }
                                        ?> ₹<?php echo $total; ?> </td>
                                                <td><?php
                                      echo $order['o_qty']; ?>
                                        </td>
                                          
                                                <td><?php echo $order['o_status']; ?></td>
                                                <td> <a href="./view-order-details.php?o_no=<?php echo $order['o_no'];?>" class="primary-btn">
                                                <i class="fa-solid fa-eye"></i>
                                        </a></td>
                                               
                                            </tr>
                                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="5" class="text-center">No Orders Found</td>
                            </tr>
                        <?php
                        }
                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>  
        </div>        	
    </section>			
    <!-- my account end   --> 

    
   <!--footer area start-->
   <?php include 'footer.php';?>