<?php require_once('header.php'); ?>

<?php
if(!isset($_SESSION['customer'])) {
    header('location: login.php');
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_id=? AND cust_status=?");
$statement->execute([$_SESSION['customer']['cust_id'],1]);

if(!$statement->rowCount()) {
    header('location: logout.php');
    exit;
}
?>

<div class="page-content-wraper">
<section class="content-page">
<div class="container">

<div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-3">
        <?php require_once('customer-sidebar.php'); ?>
    </div>

    <!-- CONTENT -->
    <div class="col-md-9">

        <h3>My Orders</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Details</th>
                        <th>Date</th>
                        <th>Transaction ID</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Method</th>
                        <th>Payment ID</th>
                    </tr>
                </thead>

                <tbody>

<?php
$limit = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$statement = $pdo->prepare("SELECT * FROM tbl_payment WHERE customer_email=? ORDER BY id DESC LIMIT $start,$limit");
$statement->execute([$_SESSION['customer']['cust_email']]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$i = $start;

foreach ($result as $row) {
    $i++;

    // SHIPPING CALCULATION
    $shipping = isset($row['shipping_cost']) ? $row['shipping_cost'] : 0;
    $subtotal = $row['paid_amount'] - $shipping;
?>
<tr>
    <td><?php echo $i; ?></td>

    <td>
        <?php
        $statement1 = $pdo->prepare("SELECT * FROM tbl_order WHERE payment_id=?");
        $statement1->execute([$row['payment_id']]);
        foreach ($statement1->fetchAll(PDO::FETCH_ASSOC) as $item) {
            echo '<strong>'.$item['product_name'].'</strong><br>';
            echo 'Size: '.$item['size'].' | Color: '.$item['color'].'<br>';
            echo 'Qty: '.$item['quantity'].' | Price: ₹'.$item['unit_price'].'<br><br>';
        }
        ?>
    </td>

    <td><?php echo $row['payment_date']; ?></td>
    <td><?php echo $row['txnid']; ?></td>

    <!-- UPDATED AMOUNT COLUMN -->
    <td>
        Subtotal: ₹<?php echo $subtotal; ?><br>
        Shipping: ₹<?php echo $shipping; ?><br>
        <b>Total: ₹<?php echo $row['paid_amount']; ?></b>
    </td>

    <td><?php echo $row['payment_status']; ?></td>
    <td><?php echo $row['payment_method']; ?></td>
    <td><?php echo $row['payment_id']; ?></td>
</tr>
<?php } ?>

                </tbody>
            </table>
        </div>

    </div>

</div>

</div>
</section>
</div>

<?php require_once('footer.php'); ?>