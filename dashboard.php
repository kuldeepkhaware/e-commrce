<?php require_once('header.php'); ?>

<?php
// LOGIN CHECK
if(!isset($_SESSION['customer'])) {
    header('location: '.BASE_URL.'logout.php');
    exit;
} else {
    $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_id=? AND cust_status=?");
    $statement->execute([$_SESSION['customer']['cust_id'],0]);
    if($statement->rowCount()) {
        header('location: '.BASE_URL.'logout.php');
        exit;
    }
}
?>

<div class="page-content-wraper">
<section class="content-page">
<div class="container">

<div class="row">

    <!-- SIDEBAR -->
   <div class="col-md-3">
    <div class="account-sidebar">
        <?php require_once('customer-sidebar.php'); ?>
    </div>
</div>

    <!-- MAIN CONTENT -->
    <div class="col-md-9">
        <div class="card p-4">

            <h3 style="margin-bottom:20px;">
                Welcome, <?php echo $_SESSION['customer']['cust_name']; ?> 👋
            </h3>

            <p>
                This is your account dashboard. From here you can manage your orders, profile and more.
            </p>

            <hr>

            <div class="row text-center">

                <div class="col-md-4">
                    <div class="card p-3">
                        <h4>Orders</h4>
                        <p>View your orders</p>
                        <a href="customer-order" class="btn btn-sm btn-color">View</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-3">
                        <h4>Profile</h4>
                        <p>Update your info</p>
                        <a href="customer-profile-update" class="btn btn-sm btn-black">Edit</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-3">
                        <h4>Logout</h4>
                        <p>Exit your account</p>
                        <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>

</div>
</section>
</div>

<?php require_once('footer.php'); ?>