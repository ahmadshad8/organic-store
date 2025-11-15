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
                                <h3>Feedback</h3>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Product</th>
                                                <th>Ratings</th>


                                                <th>Status</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                          $num=0;
                          $st = $admin->ret("SELECT * FROM `feedback` INNER JOIN `customers` on customers.c_id=feedback.c_id inner join `products`
                   on products.p_id=feedback.p_id where customers.c_id='$cid' GROUP BY feedback.f_id order by feedback.f_id desc ");
                          $num = $st->rowCount();
                          if ($num > 0) {
                              while ($feed = $st->fetch(PDO::FETCH_ASSOC)) {
                                  ?>          <tr>
                                                <td><?php echo $feed['f_date']; ?></td>
                                                <td><?php echo $feed['p_name']; ?></td>
                                                <td><?php echo $feed['ratings']; ?></td>
                                          
                                                <td><?php echo $feed['message']; ?></td>
                                               
                                               
                                            </tr>
                                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="5" class="text-center">No Feedback Found</td>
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