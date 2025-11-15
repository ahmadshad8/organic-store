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
                            <li><a href="cart.php">cart page</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
    <!--breadcrumbs area end-->
    
    <!--shopping cart area start -->
    <div class="shopping_cart_area" id="cart">
        <div class="container">  
            <form action="#"> 
                <div class="row">
                    <div class="col-12">
                        <div class="table_desc">
                            <div class="cart_page table-responsive">
                                <table>
                            <thead>
                                <tr>
                                    <th class="product_thumb">Image</th>
                                    <th class="product_name">Product</th>
                                    <th class="product-price">Price</th>
                                    <th class="product_quantity">Quantity</th>
                                    <th class="product_total">Total</th>
                                    <th class="product_total">Remove</th>

                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $grandtotal = 0;
                                $total = 0;
                                $num = 0;
                                $st = $admin->ret("SELECT * FROM `cart` inner join `products` on products.p_id=cart.p_id where `c_id`='$cid'");
                                $num = $st->rowCount();
                                if ($num > 0) {
                                    while ($cart = $st->fetch(PDO::FETCH_ASSOC)) {
                                        $qty = $cart['cr_qty'];
                                        $price = $cart['p_price'];
                                        $total = $qty * $price;
                                        $grandtotal = $grandtotal + $total;
                                        ?>
                                <tr>
                                    <td class="product_thumb"><a href="#"><img src="./admin/controller/<?php echo $cart['p_pic']; ?>" alt=""></a></td>
                                    <td class="product_name"><a href="#"><?php echo $cart['p_name']; ?></a></td>
                                    <td class="product-price"><?php echo $cart['p_price']; ?></td>
                                    <td class="product_quantity">
<?php
    if ($cart['cr_qty'] > 1) {
?>
    <button type="button" class="quantity__value quickview__value--quantity decrease"
        onclick="decrement(<?php echo $cart['cr_id']; ?>)" aria-label="quantity value" value="Decrease Value">-</button>
<?php
    }
?>

    <input type="text" class="quantity__number quickview__value--number"
        id="qty<?php echo $cart['cr_id']; ?>"
        value="<?php echo max(1, $cart['cr_qty']); ?>"
        data-counter readonly />

<?php
    if ($qty < $cart['p_qty']) {
?>
    <button type="button" class="quantity__value quickview__value--quantity increase"
        onclick="increment(<?php echo $cart['cr_id']; ?>)" aria-label="quantity value" value="Increase Value">+</button>
<?php
    } else {
        // If only 1 in stock, show message instead of increment
        if ($cart['p_qty'] == 1) {
?>
        <span class="text-warning ms-2">Only 1 left in stock</span>
<?php
        } else {
?>
        <samp class="m-1 text-danger">Out of stock</samp>
<?php
        }
    }
?>
</td>

                                    <td class="product_total"><?php echo $total; ?></td>

                                    <td class="">
                                <span onclick="removeFromCart(<?php echo $cart['cr_id']; ?>)"
                                class="icon_close">X</span>
                                </td>


                                </tr>
<?php }
                                }else{?>
                                 <tr>
                            <td colspan="4" class="shoping__cart__item table-danger text-center">
                                            <h5 style="font-weight:bolder;">
                                                Your cart is empty
                                            </h5>
                                        </td>
                                
                            </tr>
                            <?php } ?>
                               

                            </tbody>
                        </table>   
                            </div>  
                            <div class="cart_submit">
                                <a  href="./shop.php" style="background-color:black;border:3px solid black;
                                color:white;padding:8px">Continue Shopping</a>
                            </div>      
                        </div>
                     </div>
                 </div>
                 <!--coupon code area start-->
                <div class="coupon_area">
                    <div class="row">
                        
                        <div class="col-lg-6 col-md-6">
                            <div class="coupon_code right">
                                <h3>Cart Totals</h3>
                                <div class="coupon_inner">
                                   <div class="cart_subtotal">
                                       <p>Subtotal</p>
                                       <p class="cart_amount">₹
                                       <?php echo $grandtotal; ?></p>
                                   </div>
                                   
                                   <div class="cart_subtotal">
                                       <p>Total</p>
                                       <p class="cart_amount">₹
                                       <?php echo $grandtotal; ?></p>
                                   </div>
                                   <div class="checkout_btn">
                                   <?php if ($num > 0) { ?>

                                       <a href="./checkout.php">Proceed to Checkout</a>
                                       <?php } ?>
                                   </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--coupon code area end-->
            </form> 
        </div>     
    </div>
    <!--shopping cart area end -->
    
   <!--footer area start-->
  <?php include 'footer.php';?>
  <script>
    function increment(cr_id) {
        console.log("dfdg",cr_id)
  
        var inputField = document.getElementById('qty'+cr_id);

        var qty = parseInt(inputField.value);
    
        inputField.value = qty + 1;

        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("cart").innerHTML = this.responseText;
            }
        };
        xmlhttp.open("GET", "./update_cart.php?cr_id=" + cr_id + "&action=increment", true);
        xmlhttp.send();
    }

    function decrement(cr_id) {
        var inputField = document.getElementById('qty'+ cr_id);
        var qty = parseInt(inputField.value);
        if (qty > 1) {
            inputField.value = qty - 1;

            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("cart").innerHTML = this.responseText;
                }
            };
            xmlhttp.open("GET", "./update_cart.php?cr_id=" + cr_id + "&action=decrement", true);
            xmlhttp.send();
        }
    }

    function removeFromCart(cr_id) {
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("cart").innerHTML = this.responseText;
            }
        };
        xmlhttp.open("GET", "./remove-from-cart.php?cr_id=" + cr_id, true);
        xmlhttp.send();
    }
</script>