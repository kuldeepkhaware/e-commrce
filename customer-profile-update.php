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

        <h3>Profile Update</h3>

        <?php if(!empty($error_message)): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if(!empty($success_message)): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <?php $csrf->echoInputField(); ?>

            <div class="row">

                <div class="col-md-6">
                    <label>Full Name *</label>
                    <input type="text" class="form-control" name="cust_name"
                    value="<?php echo $_SESSION['customer']['cust_name']; ?>">
                </div>

                <div class="col-md-6">
                    <label>Company Name</label>
                    <input type="text" class="form-control" name="cust_cname"
                    value="<?php echo $_SESSION['customer']['cust_cname']; ?>">
                </div>

                <div class="col-md-6">
                    <label>Email</label>
                    <input type="text" class="form-control"
                    value="<?php echo $_SESSION['customer']['cust_email']; ?>" disabled>
                </div>

                <div class="col-md-6">
                    <label>Phone *</label>
                    <input type="text" class="form-control" name="cust_phone"
                    value="<?php echo $_SESSION['customer']['cust_phone']; ?>">
                </div>

                <div class="col-md-12">
                    <label>Address *</label>
                    <textarea name="cust_address" class="form-control"><?php echo $_SESSION['customer']['cust_address']; ?></textarea>
                </div>

                <div class="col-md-6">
                    <label>Country *</label>
                    <select name="cust_country" class="form-control">
                        <?php
                        $statement = $pdo->prepare("SELECT * FROM tbl_country ORDER BY country_name ASC");
                        $statement->execute();
                        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
                        ?>
                        <option value="<?php echo $row['country_id']; ?>"
                        <?php if($row['country_id'] == $_SESSION['customer']['cust_country']) echo 'selected'; ?>>
                        <?php echo $row['country_name']; ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>City *</label>
                    <input type="text" class="form-control" name="cust_city"
                    value="<?php echo $_SESSION['customer']['cust_city']; ?>">
                </div>

                <div class="col-md-6">
                    <label>State *</label>
                    <input type="text" class="form-control" name="cust_state"
                    value="<?php echo $_SESSION['customer']['cust_state']; ?>">
                </div>

                <div class="col-md-6">
                    <label>Zip Code *</label>
                    <input type="text" class="form-control" name="cust_zip"
                    value="<?php echo $_SESSION['customer']['cust_zip']; ?>">
                </div>

            </div>

            <br>

            <input type="submit" class="btn btn-md btn-color" value="Update Profile" name="form1">

        </form>

    </div>

</div>

</div>
</section>
</div>

<?php require_once('footer.php'); ?>