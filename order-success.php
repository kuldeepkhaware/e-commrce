<?php require_once('header.php'); ?>

<?php
$order_id = isset($_GET['id']) ? $_GET['id'] : '';
?>

<div class="page-content-wraper">
<section class="content-page">
<div class="container mtb-80 text-center">

<div class="row justify-content-center">
<div class="col-md-8">

<div style="padding:40px;border:1px solid #eee;border-radius:10px;background:#fff;">

<h2 style="color:#28a745;font-weight:600;">🎉 Order Placed Successfully!</h2>

<br>

<p style="font-size:16px;">
Thank you for your order. Your order has been placed successfully.
</p>

<?php if($order_id != ''): ?>
<p><strong>Order ID:</strong> <?php echo $order_id; ?></p>
<?php endif; ?>

<br>

<div style="padding:15px;background:#f8f9fa;border-radius:5px;">
<p style="margin:0;">
<strong>Payment Method:</strong> Cash on Delivery
</p>
<p style="margin:0;">
Please keep cash ready at the time of delivery.
</p>
</div>

<br><br>

<div class="row">
<div class="col-md-6">
<a href="index.php" class="btn btn-lg btn-color form-full-width">
Continue Shopping
</a>
</div>

<div class="col-md-6">
<a href="dashboard.php" class="btn btn-lg btn-outline-secondary form-full-width">
My Orders
</a>
</div>
</div>

</div>

</div>
</div>

</div>
</section>
</div>

<?php require_once('footer.php'); ?>