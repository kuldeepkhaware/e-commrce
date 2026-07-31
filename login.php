<?php require_once('header.php'); ?>

<?php
// Banner
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$banner_login = $row['banner_login'];

$error_message = '';
$success_message = '';

// LOGIN LOGIC
if(isset($_POST['form1'])) {

    if(empty($_POST['cust_email']) || empty($_POST['cust_password'])) {
        $error_message = "Email and Password required!";
    } else {

        $cust_email = strip_tags($_POST['cust_email']);
        $cust_password = strip_tags($_POST['cust_password']);

        $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_email=?");
        $statement->execute([$cust_email]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if(!$row) {
            $error_message = "Email not found!";
        } else {

            // ✅ PASSWORD VERIFY (IMPORTANT FIX)
            if(!password_verify($cust_password, $row['cust_password'])) {
                $error_message = "Wrong password!";
            } else {

                if($row['cust_status'] == 0) {
                    $error_message = "Account inactive!";
                } else {

                    // ✅ SESSION SET
                    $_SESSION['customer'] = $row;

                    // ✅ REDIRECT
                    header("location: checkout.php");
                    exit;
                }
            }
        }
    }
}
?>

<div class="page-content-wraper">
<section class="content-page">
<div class="container">

<div class="row">

<!-- LOGIN -->
<div class="col-md-6">
    <div class="form-border-box">

        <form method="post">

            <h2>Registered Customers</h2>

            <?php if($error_message): ?>
                <div style="color:red;"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <div class="form-field-wrapper">
                <label>Email *</label>
                <input class="input-md form-full-width"
                       name="cust_email"
                       type="email"
                       required>
            </div>

            <div class="form-field-wrapper">
                <label>Password *</label>
                <input class="input-md form-full-width"
                       name="cust_password"
                       type="password"
                       required>
            </div>

            <div class="form-field-wrapper">
                <input type="submit"
                       name="form1"
                       class="btn btn-md btn-black"
                       value="Sign In">
            </div>

        </form>
    </div>
</div>

<!-- REGISTER -->
<div class="col-md-6">
    <div class="form-border-box">
        <h2>New Customers</h2>
        <p>Create account to continue shopping</p>

        <a href="registration.php" class="btn btn-md btn-color">
            Create Account
        </a>
    </div>
</div>

</div>
</div>
</section>
</div>

<?php require_once('footer.php'); ?>