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

        <h3>Change Password</h3>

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
                    <label>New Password *</label>
                    <input type="password" class="form-control" name="cust_password">
                </div>

                <div class="col-md-6">
                    <label>Confirm Password *</label>
                    <input type="password" class="form-control" name="cust_re_password">
                </div>

            </div>

            <br>

            <input type="submit" class="btn btn-md btn-color" value="Update Password" name="form1">

        </form>

    </div>

</div>

</div>
</section>
</div>

<?php require_once('footer.php'); ?>