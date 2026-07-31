<?php require_once('header.php'); ?>

<?php
if(!isset($_SESSION['cart_p_id']) || count($_SESSION['cart_p_id']) == 0){
    echo "<h2 style='text-align:center;margin-top:100px;'>Cart is Empty</h2>";
    require_once('footer.php');
    exit;
}
?>

<section class="content-page">
<div class="container mb-80">
<div class="row">
<div class="col-sm-12">
<article class="post-8">

<form class="cart-form" method="post">

<div class="cart-product-table-wrap responsive-table">
<table>

<thead>
<tr>
<th class="product-remove"></th>
<th class="product-thumbnail"></th>
<th class="product-name">Product</th>
<th class="product-price">Price</th>
<th class="product-quantity">Quantity</th>
<th class="product-subtotal">Total</th>
</tr>
</thead>

<tbody>

<?php
$total = 0;

foreach($_SESSION['cart_p_id'] as $key => $value):

$name = $_SESSION['cart_p_name'][$key];
$price = $_SESSION['cart_p_current_price'][$key];
$qty = $_SESSION['cart_p_qty'][$key];
$image = $_SESSION['cart_p_featured_photo'][$key];

$row_total = $price * $qty;
$total += $row_total;
?>

<tr>

<td class="product-remove">
<button type="submit" name="remove" value="<?php echo $key; ?>" style="border:none;background:none;">
<i class="fa fa-times-circle"></i>
</button>
</td>

<td class="product-thumbnail">
<img src="assets/uploads/<?php echo $image; ?>" alt="" />
</td>

<td class="product-name">
<a><?php echo $name; ?></a>
</td>

<td class="product-price">
<span class="product-price-amount amount">
<span class="currency-sign">₹</span><?php echo $price; ?>
</span>
</td>

<td>
<div class="product-quantity">
<span data-value="+" class="quantity-btn quantityPlus"></span>

<input class="quantity input-lg"
name="qty[<?php echo $key; ?>]"
value="<?php echo $qty; ?>"
type="number" min="1" />

<span data-value="-" class="quantity-btn quantityMinus"></span>
</div>
</td>

<td class="product-subtotal">
<span class="product-price-sub_totle amount">
<span class="currency-sign">₹</span><?php echo $row_total; ?>
</span>
</td>

</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>

<!-- ACTION -->
<div class="row cart-actions">
<div class="col-md-6">
<div class="coupon">
<input class="input-md" name="coupon_code" placeholder="Enter Coupon Code" type="text">
<input class="btn btn-md btn-black" value="Apply Coupon" type="submit">
</div>
</div>

<div class="col-md-6 text-right">
<button class="btn btn-md btn-gray" name="update" type="submit">
Update cart
</button>
</div>
</div>

</form>

<!-- TOTAL -->
<div class="cart-collateral">
<div class="cart_totals">

<h3>Cart totals</h3>

<table>
<tr class="cart-subtotal">
<th>Subtotal</th>
<td>₹<?php echo $total; ?></td>
</tr>

<tr class="order-total">
<th>Total</th>
<td><strong>₹<?php echo $total; ?></strong></td>
</tr>
</table>

<div class="product-proceed-to-checkout">
<a class="btn btn-lg btn-color form-full-width" href="checkout.php">
Proceed to checkout
</a>
</div>

</div>
</div>

</article>
</div>
</div>
</div>
</section>

<?php
// UPDATE
if(isset($_POST['update'])){
    foreach($_POST['qty'] as $key => $qty){
        $_SESSION['cart_p_qty'][$key] = $qty;
    }
    header('location: cart.php');
    exit;
}

// REMOVE
if(isset($_POST['remove'])){
    $key = $_POST['remove'];

    unset($_SESSION['cart_p_id'][$key]);
    unset($_SESSION['cart_p_name'][$key]);
    unset($_SESSION['cart_p_qty'][$key]);
    unset($_SESSION['cart_p_current_price'][$key]);
    unset($_SESSION['cart_p_featured_photo'][$key]);

    $_SESSION['cart_p_id'] = array_values($_SESSION['cart_p_id']);
    $_SESSION['cart_p_name'] = array_values($_SESSION['cart_p_name']);
    $_SESSION['cart_p_qty'] = array_values($_SESSION['cart_p_qty']);
    $_SESSION['cart_p_current_price'] = array_values($_SESSION['cart_p_current_price']);
    $_SESSION['cart_p_featured_photo'] = array_values($_SESSION['cart_p_featured_photo']);

    header('location: cart.php');
    exit;
}
?>

<?php require_once('footer.php'); ?>