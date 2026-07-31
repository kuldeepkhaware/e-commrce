<?php require_once('header.php'); ?>

<?php

if(isset($_GET['payment']))
{
    if($_GET['payment']=="cancel")
    {
        echo "<script>alert('Payment Cancelled');</script>";
    }

    if($_GET['payment']=="failed")
    {
        echo "<script>alert('Payment Failed');</script>";
    }
}

?>


<?php

// LOGIN CHECK
if(!isset($_SESSION['customer'])) {
    echo "<script>window.location='login.php';</script>";
    exit;
}

// CART CHECK
if(!isset($_SESSION['cart_p_id'])) {
    echo "<script>window.location='cart.php';</script>";
    exit;
}

// CART DATA
$i=0;
foreach($_SESSION['cart_p_id'] as $value){ $i++; $arr_cart_p_id[$i]=$value; }

$i=0;
foreach($_SESSION['cart_p_name'] as $value){ $i++; $arr_cart_p_name[$i]=$value; }

$i=0;
foreach($_SESSION['cart_p_qty'] as $value){ $i++; $arr_cart_p_qty[$i]=$value; }

$i=0;
foreach($_SESSION['cart_p_current_price'] as $value){ $i++; $arr_cart_p_current_price[$i]=$value; }

// SHIPPING
$statement = $pdo->prepare("SELECT * FROM tbl_shipping_cost_all WHERE sca_id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$shipping_cost = isset($row['amount']) ? $row['amount'] : 0;

// TOTAL
$table_total_price = 0;
for($i=1;$i<=count($arr_cart_p_id);$i++){
    $table_total_price += $arr_cart_p_current_price[$i] * $arr_cart_p_qty[$i];
}

// ✅ ADD THIS LINE
$total = $table_total_price + $shipping_cost;

// ORDER SUBMIT
if(isset($_POST['place_order'])) {

    // UPDATE CUSTOMER
    $statement = $pdo->prepare("
    UPDATE tbl_customer SET 
    cust_name=?, cust_address=?, cust_city=?, cust_state=?, cust_zip=?, cust_phone=?
    WHERE cust_id=?
    ");
    $statement->execute([
        $_POST['cust_name'],
        $_POST['cust_address'],
        $_POST['cust_city'],
        $_POST['cust_state'],
        $_POST['cust_zip'],
        $_POST['cust_phone'],
        $_SESSION['customer']['cust_id']
    ]);

    $payment_method = $_POST['payment_method'];

$payment_method = $_POST['payment_method'];


    $payment_method = $_POST['payment_method'];

// Razorpay
if($payment_method == 'online')
{
    $_SESSION['checkout_post'] = $_POST;
    $_SESSION['checkout_total'] = $total;

    header("Location: razorpay-payment.php");
    exit;
}

// COD
$payment_method_db = 'Cash on Delivery';
$payment_status = 'Pending';
$order_status = 'Order Placed';

    $payment_id = time();
    $total = $table_total_price + $shipping_cost;

    // PAYMENT INSERT
    $statement = $pdo->prepare("
    INSERT INTO tbl_payment 
    (
        customer_id,
        customer_name,
        customer_email,
        payment_date,
        txnid,
        paid_amount,
        shipping_cost,
        card_number,
        card_cvv,
        card_month,
        card_year,
        bank_transaction_info,
        payment_method,
        payment_status,
        shipping_status,
        payment_id,
        order_status
    )
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");

    $statement->execute([
        $_SESSION['customer']['cust_id'],
        $_SESSION['customer']['cust_name'],
        $_SESSION['customer']['cust_email'],
        date('Y-m-d H:i:s'),
        'COD'.$payment_id,
        $total,
        $shipping_cost,
        '',
        '',
        '',
        '',
        'Cash on Delivery',
        $payment_method_db,
        $payment_status,
        'Pending',
        $payment_id,
        $order_status
    ]);

    // ORDER INSERT
    // for($i=1;$i<=count($arr_cart_p_id);$i++) {
    //     $statement = $pdo->prepare("
    //     INSERT INTO tbl_order 
    //     (product_id, product_name, size, color, quantity, unit_price, payment_id)
    //     VALUES (?,?,?,?,?,?,?)
    //     ");

    //     $statement->execute([
    //         $arr_cart_p_id[$i],
    //         $arr_cart_p_name[$i],
    //         'NA',
    //         'NA',
    //         $arr_cart_p_qty[$i],
    //         $arr_cart_p_current_price[$i],
    //         $payment_id
    //     ]);
    // }


for($i=1;$i<=count($arr_cart_p_id);$i++) {

    // ORDER INSERT (existing)
    $statement = $pdo->prepare("
    INSERT INTO tbl_order 
    (product_id, product_name, size, color, quantity, unit_price, payment_id)
    VALUES (?,?,?,?,?,?,?)
    ");

    $statement->execute([
        $arr_cart_p_id[$i],
        $arr_cart_p_name[$i],
        'NA',
        'NA',
        $arr_cart_p_qty[$i],
        $arr_cart_p_current_price[$i],
        $payment_id
    ]);

    // 🔥 STOCK UPDATE (ADD ONLY)

    $stmt = $pdo->prepare("SELECT p_qty FROM tbl_product WHERE p_id=?");
    $stmt->execute([$arr_cart_p_id[$i]]);
    $stock = $stmt->fetchColumn();

    // agar product nahi mila
    if($stock === false){
        continue;
    }

    $stock = (int)$stock;
    $qty = (int)$arr_cart_p_qty[$i];

    // stock check
    if($stock < $qty){
        echo "<script>alert('Stock not available');</script>";
        exit;
    }

    // update stock
    $new_stock = $stock - $qty;

    $update = $pdo->prepare("UPDATE tbl_product SET p_qty=? WHERE p_id=?");
    $update->execute([$new_stock, $arr_cart_p_id[$i]]);
}


    // CLEAR CART
    unset($_SESSION['cart_p_id']);
    unset($_SESSION['cart_p_name']);
    unset($_SESSION['cart_p_qty']);
    unset($_SESSION['cart_p_current_price']);

    echo "<script>window.location='order-success.php?id=".$payment_id."';</script>";
}
?>

<div class="page-content-wraper">
<section class="content-page">
<div class="container mb-80">

<form method="post" class="product-checkout mt-45">

<div class="row">

<!-- LEFT -->
<div class="col-md-6">

<h3>Billing Details</h3>

<div class="row">

<div class="form-field-wrapper col-sm-6">
<label>Name *</label>
<input class="input-md form-full-width" name="cust_name"
value="<?php echo $_SESSION['customer']['cust_name']; ?>" required>
</div>

<div class="form-field-wrapper col-sm-6">
<label>Phone *</label>
<input class="input-md form-full-width" name="cust_phone"
value="<?php echo $_SESSION['customer']['cust_phone']; ?>" required>
</div>

<div class="form-field-wrapper col-sm-12">
<label>Address *</label>
<input class="input-md form-full-width" name="cust_address"
value="<?php echo $_SESSION['customer']['cust_address']; ?>" required>
</div>

<div class="form-field-wrapper col-sm-6">
<label>City *</label>
<input class="input-md form-full-width" name="cust_city"
value="<?php echo $_SESSION['customer']['cust_city']; ?>" required>
</div>

<div class="form-field-wrapper col-sm-6">
<label>State *</label>
<input class="input-md form-full-width" name="cust_state"
value="<?php echo $_SESSION['customer']['cust_state']; ?>" required>
</div>

<div class="form-field-wrapper col-sm-12">
<label>Zip *</label>
<input class="input-md form-full-width" name="cust_zip"
value="<?php echo $_SESSION['customer']['cust_zip']; ?>" required>
</div>

</div>
</div>

<!-- RIGHT -->
<div class="col-md-6">

<h3>Your Order</h3>

<table class="table">

<thead>
<tr>
<th>Product</th>
<th>Total</th>
</tr>
</thead>

<tbody>
<?php for($i=1;$i<=count($arr_cart_p_id);$i++): ?>
<tr>
<td><?php echo $arr_cart_p_name[$i]; ?> × <?php echo $arr_cart_p_qty[$i]; ?></td>
<td>₹<?php echo $arr_cart_p_current_price[$i] * $arr_cart_p_qty[$i]; ?></td>
</tr>
<?php endfor; ?>
</tbody>

<tfoot>
<tr><th>Subtotal</th><td>₹<?php echo $table_total_price; ?></td></tr>
<tr><th>Shipping</th><td>₹<?php echo $shipping_cost; ?></td></tr>
<tr><th>Total</th><td><strong>₹<?php echo $total; ?></strong></td></tr>
</tfoot>

</table>

<div style="margin:20px 0">

<label>
<input type="radio"
name="payment_method"
value="cod"
checked
style="display:inline-block !important;visibility:visible !important;opacity:1 !important;position:static !important;width:20px;height:20px;">
 Cash On Delivery
</label>

<br><br>

<label>
<input type="radio"
name="payment_method"
value="online"
style="display:inline-block !important;visibility:visible !important;opacity:1 !important;position:static !important;width:20px;height:20px;">
 Razorpay
</label>

</div>
<button type="submit" name="place_order"
class="btn btn-lg btn-color form-full-width mt-20">
Place Order
</button>

</div>

</div>
</form>

</div>
</section>
</div>

<?php require_once('footer.php'); ?>