<?php require_once('header.php'); ?>

<?php

// ERROR SHOW (DEV MODE)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Banner
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$banner_registration = $row['banner_registration'];

$error_message = '';
$success_message = '';

if(isset($_POST['form1'])) {

    $valid = 1;

    // VALIDATION
    if(empty($_POST['cust_name'])) {
        $valid = 0;
        $error_message .= "Name required<br>";
    }

    if(empty($_POST['cust_email'])) {
        $valid = 0;
        $error_message .= "Email required<br>";
    }

    if(empty($_POST['cust_password']) || empty($_POST['cust_re_password'])) {
        $valid = 0;
        $error_message .= "Password required<br>";
    }

    if($_POST['cust_password'] != $_POST['cust_re_password']) {
        $valid = 0;
        $error_message .= "Password not match<br>";
    }

    // CHECK EMAIL EXIST
    $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_email=?");
    $statement->execute([$_POST['cust_email']]);
    if($statement->rowCount() > 0) {
        $valid = 0;
        $error_message .= "Email already exists<br>";
    }

    // INSERT
    if($valid == 1) {

        $statement = $pdo->prepare("
        INSERT INTO tbl_customer (
            cust_name,
            cust_cname,
            cust_email,
            cust_phone,
            cust_country,
            cust_address,
            cust_city,
            cust_state,
            cust_zip,
            cust_b_name,
            cust_b_cname,
            cust_b_phone,
            cust_b_country,
            cust_b_address,
            cust_b_city,
            cust_b_state,
            cust_password,
            cust_status
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1)
        ");

        $statement->execute([
            $_POST['cust_name'],                 // name
            $_POST['cust_name'],                 // company name
            $_POST['cust_email'],
            '9999999999',                        // phone
            1,                                   // country id
            'NA',                                // address
            'NA',                                // city
            'NA',                                // state
            '000000',                            // zip
            $_POST['cust_name'],                 // billing name
            $_POST['cust_name'],                 // billing company
            '9999999999',
            1,
            'NA',
            'NA',
            'NA',                                // ✅ cust_b_state added
            password_hash($_POST['cust_password'], PASSWORD_DEFAULT),
            // secure password
        ]);

        $success_message = "Registration Successful! Now Login";
    }
}
?>

<div class="page-content-wraper">
<section class="content-page">
<div class="container">

<div class="row">

<!-- LEFT (REGISTER FORM) -->
<div class="col-md-6">
    <div class="form-border-box">

        <form method="post">

            <h2>Create Account</h2>

            <!-- ERROR -->
            <?php if($error_message): ?>
                <div style="color:red;"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <!-- SUCCESS -->
            <?php if($success_message): ?>
                <div style="color:green;"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <div class="form-field-wrapper">
                <label>Full Name *</label>
                <input class="input-md form-full-width" name="cust_name" required>
            </div>

            <div class="form-field-wrapper">
                <label>Email *</label>
                <input class="input-md form-full-width" name="cust_email" type="email" required>
            </div>

            <div class="form-field-wrapper">
                <label>Password *</label>
                <input class="input-md form-full-width" name="cust_password" type="password" required>
            </div>

            <div class="form-field-wrapper">
                <label>Confirm Password *</label>
                <input class="input-md form-full-width" name="cust_re_password" type="password" required>
            </div>

            <div class="form-field-wrapper">
                <input type="submit" name="form1" class="btn btn-md btn-color" value="Register">
            </div>

        </form>
    </div>
</div>

<!-- RIGHT -->
<div class="col-md-6">
    <div class="form-border-box">
        <h2>Already have account?</h2>
        <p>Login to continue</p>

        <a href="login.php" class="btn btn-md btn-black">
            Go to Login
        </a>
    </div>
</div>

</div>
</div>
</section>
</div>

<?php require_once('footer.php'); ?>