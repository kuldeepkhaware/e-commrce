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

        <h3>Billing & Shipping</h3>

        <?php if(!empty($success_message)): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <?php $csrf->echoInputField(); ?>

            <div class="row">

                <!-- BILLING -->
                <div class="col-md-6">
                    <h4>Billing Address</h4>

                    <input type="text" class="form-control" name="cust_b_name"
                    value="<?php echo $_SESSION['customer']['cust_b_name']; ?>" placeholder="Full Name"><br>

                    <input type="text" class="form-control" name="cust_b_cname"
                    value="<?php echo $_SESSION['customer']['cust_b_cname']; ?>" placeholder="Company"><br>

                    <input type="text" class="form-control" name="cust_b_phone"
                    value="<?php echo $_SESSION['customer']['cust_b_phone']; ?>" placeholder="Phone"><br>

                    <select name="cust_b_country" class="form-control">
                        <?php
                        $statement = $pdo->prepare("SELECT * FROM tbl_country ORDER BY country_name ASC");
                        $statement->execute();
                        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
                        ?>
                        <option value="<?php echo $row['country_id']; ?>"
                        <?php if($row['country_id'] == $_SESSION['customer']['cust_b_country']) echo 'selected'; ?>>
                        <?php echo $row['country_name']; ?>
                        </option>
                        <?php } ?>
                    </select><br>

                    <textarea name="cust_b_address" class="form-control" placeholder="Address"><?php echo $_SESSION['customer']['cust_b_address']; ?></textarea><br>

                    <input type="text" class="form-control" name="cust_b_city"
                    value="<?php echo $_SESSION['customer']['cust_b_city']; ?>" placeholder="City"><br>

                    <input type="text" class="form-control" name="cust_b_state"
                    value="<?php echo $_SESSION['customer']['cust_b_state']; ?>" placeholder="State"><br>

                    <input type="text" class="form-control" name="cust_b_zip"
                    value="<?php echo $_SESSION['customer']['cust_b_zip']; ?>" placeholder="Zip Code">
                </div>

                <!-- SHIPPING -->
                <div class="col-md-6">
                    <h4>Shipping Address</h4>

                    <input type="text" class="form-control" name="cust_s_name"
                    value="<?php echo $_SESSION['customer']['cust_s_name']; ?>" placeholder="Full Name"><br>

                    <input type="text" class="form-control" name="cust_s_cname"
                    value="<?php echo $_SESSION['customer']['cust_s_cname']; ?>" placeholder="Company"><br>

                    <input type="text" class="form-control" name="cust_s_phone"
                    value="<?php echo $_SESSION['customer']['cust_s_phone']; ?>" placeholder="Phone"><br>

                    <select name="cust_s_country" class="form-control">
                        <?php
                        $statement = $pdo->prepare("SELECT * FROM tbl_country ORDER BY country_name ASC");
                        $statement->execute();
                        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
                        ?>
                        <option value="<?php echo $row['country_id']; ?>"
                        <?php if($row['country_id'] == $_SESSION['customer']['cust_s_country']) echo 'selected'; ?>>
                        <?php echo $row['country_name']; ?>
                        </option>
                        <?php } ?>
                    </select><br>

                    <textarea name="cust_s_address" class="form-control" placeholder="Address"><?php echo $_SESSION['customer']['cust_s_address']; ?></textarea><br>

                    <input type="text" class="form-control" name="cust_s_city"
                    value="<?php echo $_SESSION['customer']['cust_s_city']; ?>" placeholder="City"><br>

                    <input type="text" class="form-control" name="cust_s_state"
                    value="<?php echo $_SESSION['customer']['cust_s_state']; ?>" placeholder="State"><br>

                    <input type="text" class="form-control" name="cust_s_zip"
                    value="<?php echo $_SESSION['customer']['cust_s_zip']; ?>" placeholder="Zip Code">
                </div>

            </div>

            <br>

            <input type="submit" class="btn btn-md btn-color" value="Update Address" name="form1">

        </form>

    </div>

</div>

</div>
</section>
</div>

<?php require_once('footer.php'); ?>