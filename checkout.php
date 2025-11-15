<?php include 'navbar.php';?>
<!--Offcanvas menu area end-->
<style>
    .custom-control.custom-radio .form-check-input {
    width: 16px;  /* Standard radio button size */
    height: 16px;
    margin-right: 5px;
    vertical-align: middle;
}

</style>
<!--breadcrumbs area start-->
<div class="breadcrumbs_area">
    <div class="container">   
        <div class="row">
            <div class="col-12"><br><br>
                <div class="breadcrumb_content">
                    <ul>
                        <li><a href="index.php">home</a></li>
                        <li><a href="checkout.php">checkout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>         
</div>
<!--breadcrumbs area end-->

<!--Checkout page section-->
<div class="Checkout_section">
    <div class="container">
        <div class="checkout_form">
            <form action="./controller/place-order.php" method="post"> <!-- Single Form Starts Here -->
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <h3>Billing Details</h3>
                        <div class="row">
    <div class="col-lg-6 mb-20">
        <label>Name <span>*</span></label>
        <input type="text" name="name" pattern="[A-Za-z\s]+" 
               title="Only alphabets are allowed" placeholder="Name" required>    
    </div>
    <div class="col-lg-6 mb-20">
        <label>Phone <span>*</span></label>
        <input type="tel" name="phone" pattern="[6-9]\d{9}" 
               title="Phone number must be 10 digits starting with 6, 7, 8, or 9" 
                placeholder="Phone" required>
    </div> 

    <div class="col-lg-12 mb-20">
        <label>Email Address <span>*</span></label>
        <input type="email" name="email" 
               placeholder="Email" required>
    </div> 
    <div class="col-12 mb-20">
        <label>Address <span>*</span></label>
        <input type="text" name="address" placeholder="Address" required>     
    </div>

    <div class="col-12 mb-20">
        <label>City <span>*</span></label>
        <input type="text" name="city" pattern="[A-Za-z\s]+"
               title="Only alphabets are allowed" placeholder="City" required>     
    </div>

    <div class="col-12 mb-20">
        <label>Zip Code <span>*</span></label>
        <input type="text" name="zip" pattern="\d{6}" 
               title="Zip code must be exactly 6 digits" placeholder="Zip code" required>     
    </div>

   
</div>

                    </div>
                    <div class="col-lg-6 col-md-6">
                        <h3>Your order</h3> 
                        <div class="order_table table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $grandtotal = 0;
                                $total = 0;
                                $num = 0;
                                $stmt = $admin->ret("SELECT * FROM `cart` INNER JOIN `products` ON products.p_id=cart.p_id WHERE `c_id`='$cid'");
                                while ($cart = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $num = $stmt->rowCount();
                                    $qty = $cart['cr_qty'];
                                    $price = $cart['p_price'];
                                    $total = $qty * $price;
                                    $grandtotal += $total;
                                ?>
                                    <tr>
                                        <td> <?php echo $cart['p_name']; ?> <strong> × <?php echo $cart['cr_qty']; ?></strong></td>
                                        <td> <?php echo $cart['p_price']; ?></td>
                                        <td> ₹<?php echo $grandtotal; ?></td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr class="order_total">
                                        <th>Order Total</th>
                                        <td colspan="40"><strong>₹<?php echo $grandtotal; ?></strong></td>
                                    </tr>
                                    <?php } ?>
                                </tfoot>
                            </table>     
                        </div>
                        
                        <div class="payment_method">
                            <div class="checkout__content--input__box--wrapper">
                                <div class="form">
                                    <!-- UPI / NetBanking Option -->
                                    <div class="custom-control custom-radio">
                                        <input id="credit" name="paymentMethod" type="radio" class="form-check-input" value="upi" onclick="cardform(this.value)" required>
                                        <label class="custom-control-label" for="credit">UPI/Netbanking</label>
                                        <div style="display: none;" id="upi_div">
                                            <div style="display: flex;justify-content:center">
                                                <img src="https://th.bing.com/th/id/OIP.-I8JMVhpM31DO8sqEGpocgHaHa?w=187&h=187&c=7&r=0&o=5&dpr=1.3&pid=1.7" class="mb-3" alt="UPI QR">
                                            </div>
                                            <div class="billing-address-form">
                                                <div class="col-12">
                                                    <div class="card border-0 mb-3">
                                                    <input id="trans_id" class="checkout__input--field border-radius-5" name="trans_id" 
                                                    type="text" placeholder="Enter Transaction ID" pattern="\d{12}" title="Please enter exactly 12 digits">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Cash on Delivery Option -->
                                    <div class="custom-control custom-radio">
                                        <input id="debit" name="paymentMethod" type="radio" class="form-check-input" value="cash" onclick="cardform(this.value)" required>
                                        <label class="custom-control-label" for="debit">Cash on Delivery</label>
                                        <div style="display: none;" id="cash_div">
                                            <b>Pay when you receive the item</b>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
<br>
                        <div class="order_button">
                            <button type="submit" name="place">Proceed to PayPal</button> 
                        </div>    
                    </div>
                </div> 
            </form> <!-- Single Form Ends Here -->
        </div> 
    </div>       
</div>
<!--Checkout page section end-->

<!--footer area start-->
<?php include 'footer.php';?>

<script>
    function cardform(myvalue) {
        let upiDiv = document.getElementById('upi_div');
        let cashDiv = document.getElementById('cash_div');
        let transId = document.getElementById('trans_id');

        if (myvalue === 'upi') {
            upiDiv.style.display = 'block';
            cashDiv.style.display = 'none';
            transId.setAttribute('required', 'true'); // Make Transaction ID required
        } else {
            upiDiv.style.display = 'none';
            cashDiv.style.display = 'block';
            transId.removeAttribute('required'); // Remove required for cash
        }
    }
</script>

