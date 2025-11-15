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
                                <h3>Payments</h3>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Total</th>
                                                <th>Payment Mode</th>


                                                <th>Status</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                         $grandtotal = 0;
                         $total = 0;
                         $num = 0;
                         $st = $admin->ret("SELECT * FROM `payments` INNER JOIN `orders` on orders.o_id=payments.o_id inner join `products`
                          on products.p_id=orders.p_id where orders.c_id='$cid' GROUP BY payments.o_no order by payments.py_id desc ");
                         $num = $st->rowCount();
                         if ($num > 0) {
                             while ($payment = $st->fetch(PDO::FETCH_ASSOC)) {
                                 $orkey = $payment['o_no'];
                                 ?>        <tr>
                                                <td><?php echo $payment['py_date']; ?></td>
                                                <td>  <?php
                                        $total = 0;
                                        $stmt = $admin->ret("SELECT * FROM `payments` inner join `orders` on orders.o_id=payments.o_id 
                                        inner join `products` on products.p_id=orders.p_id where orders.c_id='$cid' and payments.o_no='$orkey' ");
                                        while ($py = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            $total = $total + $py['py_total'];
                                        } ?><span>
                                        ₹
                                        <?php echo $total ?>
                                    </span></td>
                                                <td><?php echo $payment['py_method']; ?></td>
                                          
                                                <td><?php echo $payment['py_status']; ?></td>
                                               
                                               
                                            </tr>
                                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="5" class="text-center">No Payments Found</td>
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