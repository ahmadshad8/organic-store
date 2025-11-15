<?php include 'navbar.php';
$orkey = $_GET['o_no'];
$stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.p_id=orders.p_id WHERE orders.c_id='$cid' AND orders.o_no='$orkey'");
$order = $stmt->fetch(PDO::FETCH_ASSOC);?>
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
    <style>
    /* Order Tracking Styling */
    .track {
        display: flex;
        justify-content: space-between;
        margin-top: 30px;
        padding: 20px;
        position: relative;
        background: #f8f8f8;
        border-radius: 10px;
    }
    
    .track::before {
        content: "";
        position: absolute;
        top: 50%;
        left: 10%;
        width: 80%;
        height: 5px;
        background: #ddd;
        transform: translateY(-50%);
        z-index: 0;
    }
    
    .step {
        position: relative;
        text-align: center;
        flex: 1;
        z-index: 1;
    }

    .step .icon {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #ddd;
        color: white;
        font-size: 18px;
        margin-bottom: 10px;
        transition: 0.3s ease-in-out;
    }

    .step.active .icon {
        background: #7fad39;
    }

    .step .text {
    font-size: 14px;
    font-weight: bold;
    color: #777;
    display: block;
    margin-top: 8px; 
    }

    .step.active .text {
        color: #7fad39;
    }

    /* Progress Line Based on Status */
    .track .step.active ~ .step::before {
        background: #7fad39;
    }

    .track .step.active::before {
        content: "";
        position: absolute;
        top: 50%;
        left: 0;
        width: 100%;
        height: 5px;
        background: #7fad39;
        transform: translateY(-50%);
        z-index: -1;
    }
</style>
    
    
    <!-- my account start  -->
    <section class="shoping-cart spad" >
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <article class="card">
                    <header class="card-header" style="background: #7fad39;color:white;font-weight:bolder"> My Orders / Tracking </header>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <th>Order Date: <?php echo $order['o_date']; ?></th>
                                    <th>Total Amount: ₹<?php
                                        $total = 0;
                                        $stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.p_id=orders.p_id WHERE orders.o_no='$orkey'");
                                        while ($or = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            $total += $or['o_total'];
                                        }
                                        echo $total;
                                    ?></th>
                                    <th>Total Payable: ₹<?php echo $total; ?></th>
                                    <th>
                                        <?php if ($order['o_status'] == 'Cancelled') { ?>
                                            <span class="text-danger font-weight-bolder">Order Cancelled</span>
                                        <?php } else if ($order['o_status'] == "Delivered") { ?>
                                            <span class="text-success font-weight-bolder"><?php echo $order['o_status']; ?></span>
                                        <?php } else { ?>
                                            <a onclick="return confirm('Are you sure, want to cancel this order?')" href="./controller/cancel-order.php?o_no=<?php echo $order['o_no']; ?>" class="btn btn-warning">Cancel Order</a>
                                        <?php } ?>
                                    </th>
                                </tr>
                            </table>
                        </div>

                        <!-- Order Tracking -->
                        <div class="track">
                            <div class="step <?php echo ($order['o_status'] == 'Placed' || $order['o_status'] == 'Picked by delivery Person' || $order['o_status'] == 'On the way' || $order['o_status'] == 'Delivered') ? 'active' : ''; ?>">
                                <span class="icon"><i class="fa fa-check"></i></span>
                                <span class="text">Order confirmed</span>
                            </div>
                            <div class="step <?php echo ($order['o_status'] == 'Picked by delivery Person' || $order['o_status'] == 'On the way' || $order['o_status'] == 'Delivered') ? 'active' : ''; ?>">
                                <span class="icon"><i class="fa fa-user"></i></span>
                                <span class="text">Picked by delivery Person</span>
                            </div>
                            <div class="step <?php echo ($order['o_status'] == 'On the way' || $order['o_status'] == 'Delivered') ? 'active' : ''; ?>">
                                <span class="icon"><i class="fa fa-truck"></i></span>
                                <span class="text">On the way</span>
                            </div>
                            <div class="step <?php echo ($order['o_status'] == 'Delivered') ? 'active' : ''; ?>">
                                <span class="icon"><i class="fa fa-box"></i></span>
                                <span class="text">Delivered</span>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive p-2">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.p_id=orders.p_id WHERE orders.c_id='$cid' AND orders.o_no='$orkey'");
                                while ($orderItem = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex" style="align-items:center;gap:2%">
                                                <div><img style="width:70px;height:70px;border-radius:50%;object-fit:cover" src="./admin/controller/<?php echo $orderItem['p_pic']; ?>" alt=""></div>
                                                <div><span class="text-muted font-weight-bold"><?php echo $orderItem['p_name']; ?></span></div>
                                            </div>
                                        </td>
                                        <td>₹<?php echo $orderItem['p_price']; ?></td>
                                        <td><?php echo $orderItem['o_qty']; ?></td>
                                        <td>₹<?php echo $orderItem['o_total']; ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </article>
            </div>
        </div>
    </div>
    
</section>
<?php
$stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.p_id=orders.p_id WHERE orders.c_id='$cid' AND orders.o_no='$orkey'");
$orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$availableProducts = [];
$givenFeedbacks = [];
$hasDeliveredItems = false;

foreach ($orderItems as $item) {
    if ($item['o_status'] == 'Delivered') {
        $hasDeliveredItems = true;
        $pid = $item['p_id'];
        $oid = $item['o_id'];

        $checkFeedback = $admin->ret("SELECT * FROM `feedback` WHERE `p_id`='$pid' AND `o_id`='$oid' AND `c_id`='$cid'");
        if ($checkFeedback->rowCount() == 0) {
            $availableProducts[] = $item;
        } else {
            $feedback = $checkFeedback->fetch(PDO::FETCH_ASSOC);
            if ($feedback) {
                $item['rating'] = $feedback['rating'] ?? 0;
                $item['message'] = $feedback['message'] ?? '';
                $givenFeedbacks[] = $item;
            }
        }
    }
}
?>

<?php if (!empty($availableProducts)) { ?>
    <div class="container mt-5">
        <div class="card p-4 shadow-sm" style="border-radius: 10px; background: #f8f8f8;">
            <h4 class="mb-4" style="color: rgb(33, 23, 84); font-weight: bold;">Leave Feedback for Delivered Products</h4>

            <label class="form-label mb-2">Select a product:</label>
            <select class="form-select mb-4 w-100" id="productSelector">
                <option value="">-- Choose a product --</option>
                <?php foreach ($availableProducts as $item) {
                    $value = $item['p_id'] . '_' . $item['o_id'];
                    echo '<option value="' . $value . '">' . $item['p_name'] . '</option>';
                } ?>
            </select>

            <?php foreach ($availableProducts as $item) {
                $formId = 'form_' . $item['p_id'] . '_' . $item['o_id'];
                ?>
                <form action="./controller/feedback.php" method="POST" class="feedback-form mb-4 border rounded p-3 bg-white shadow-sm" id="<?php echo $formId; ?>" style="display: none;">
                    <input type="hidden" name="c_id" value="<?php echo $cid; ?>">
                    <input type="hidden" name="c_email" value="<?php echo $customer['c_email']; ?>">
                    <input type="hidden" name="p_id" value="<?php echo $item['p_id']; ?>">
                    <input type="hidden" name="o_id" value="<?php echo $item['o_id']; ?>">

                    <div class="mb-2"><strong>Product:</strong> <?php echo $item['p_name']; ?></div>

                    <div class="mb-2">
                        <label class="form-label">Rating:</label>
                        <select name="rating" class="form-select w-auto" required>
                            <option value="5">★★★★★</option>
                            <option value="4">★★★★☆</option>
                            <option value="3">★★★☆☆</option>
                            <option value="2">★★☆☆☆</option>
                            <option value="1">★☆☆☆☆</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Your Feedback:</label>
                        <textarea name="message" class="form-control" rows="4" placeholder="Write your thoughts about the product..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success" name="submit">Submit Feedback</button>
                </form>
            <?php } ?>
        </div>
    </div>

    <!-- JavaScript to show the selected form -->
    <script>
        const selector = document.getElementById('productSelector');
        const forms = document.querySelectorAll('.feedback-form');

        selector.addEventListener('change', function () {
            const selectedValue = this.value;

            forms.forEach(form => {
                form.style.display = 'none';
            });

            if (selectedValue) {
                const selectedForm = document.getElementById('form_' + selectedValue);
                if (selectedForm) {
                    selectedForm.style.display = 'block';
                }
            }
        });
    </script>
<?php } elseif ($hasDeliveredItems) { ?>
    <div class="container mt-5">
        <div class="alert alert-info font-weight-bold">Feedback already sent.</div>
    </div>
<?php } ?>

<!-- Display previous feedbacks -->
<?php if (!empty($givenFeedbacks)) { ?>
    <div class="container mt-4">
        <h4 style="color: rgb(33, 23, 84); font-weight: bold;">Your Feedbacks</h4>
        <?php foreach ($givenFeedbacks as $feedback) { ?>
            <div class="card my-3 shadow-sm" style="border-left: 5px solid #28a745;">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $feedback['p_name']; ?></h5>
                    <p class="mb-1">
                        <strong>Rating:</strong>
                        <?php echo str_repeat('★', (int)$feedback['rating']) . str_repeat('☆', 5 - (int)$feedback['rating']); ?>
                    </p>
                    <p class="card-text"><?php echo htmlspecialchars($feedback['message']); ?></p>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>




        <!-- my account section end -->

        <!-- Start shipping section -->
       
        <!-- End shipping section -->

    </main>

    <!-- Start footer section -->
   <?php include 'footer.php';?>