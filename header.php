<?php
ob_start();
session_start();

include(__DIR__ . "/admin/inc/config.php");
include(__DIR__ . "/admin/inc/functions.php");
include(__DIR__ . "/admin/inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();

/* ================= SETTINGS ================= */
$base_url = "http://localhost/ecommerce/";

$meta_title_home = "My Website";
$meta_keyword_home = "";
$meta_description_home = "";
$logo = "logo.png";
$favicon = "";

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);

if($row){
    $logo = $row['logo'] ?? $logo;
    $favicon = $row['favicon'] ?? '';
    $meta_title_home = $row['meta_title_home'] ?? $meta_title_home;
    $meta_keyword_home = $row['meta_keyword_home'] ?? '';
    $meta_description_home = $row['meta_description_home'] ?? '';
}

/* ================= CART ================= */
$cart_count = 0;
$cart_total = 0;

if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $item){
        $cart_count += $item['qty'];
        $cart_total += ($item['price'] * $item['qty']);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $meta_title_home; ?></title>

<meta name="keywords" content="<?php echo $meta_keyword_home; ?>">
<meta name="description" content="<?php echo $meta_description_home; ?>">

<link rel="icon" href="assets/uploads/<?php echo $favicon; ?>">
<link rel="stylesheet" href="css/plugins/owl.carousel.css">
<link rel="stylesheet" href="css/plugins/bootstrap.css">
<link rel="stylesheet" href="css/plugins/font-awesome.min.css">
<link rel="stylesheet" href="css/plugins/animate.css">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="plugins/rev_slider/css/settings-ver.5.3.1.css">

</head>
<?php
$cart_count = 0;
$cart_total = 0;

if(isset($_SESSION['cart_p_id'])) {
    for($i=0;$i<count($_SESSION['cart_p_id']);$i++) {
        $cart_count += $_SESSION['cart_p_qty'][$i];
        $cart_total += $_SESSION['cart_p_current_price'][$i] * $_SESSION['cart_p_qty'][$i];
    }
}
?>

<?php
// ❤️ WISHLIST COUNT
$wishlist_count = 0;

if(isset($_SESSION['wishlist_p_id'])) {
    $wishlist_count = count($_SESSION['wishlist_p_id']);
}  ?>

<body>

<!-- ================= HEADER ================= -->
<header class="header">

<!-- TOPBAR -->
<div class="header-topbar">
    <div class="header-topbar-inner">

        <div class="topbar-left hidden-sm-down">
            <div class="phone">
                <i class="fa fa-phone"></i> Customer Support : <b><?= $row['contact_phone']; ?></b>
            </div>
        </div>

        <div class="topbar-right">
            <ul class="list-none">

                <?php if(isset($_SESSION['customer'])): ?>
                    <li><a href="<?php echo $base_url; ?>dashboard.php">My Account</a></li>
                <?php else: ?>
                    <li><a href="<?php echo $base_url; ?>login">Login</a></li>
                <?php endif; ?>

                <li><a href="<?php echo $base_url; ?>about">About</a></li>
                <li><a href="<?php echo $base_url; ?>contact">Contact</a></li>
                <li><a href="<?php echo $base_url; ?>contact">FRANCHISE</a></li>
                <li><a href="<?php echo $base_url; ?>contact">STORE LOCATOR</a></li>
                <li><a href="<?php echo $base_url; ?>contact">TRACK ORDER</a></li>
                
                



            </ul>
        </div>

    </div>
</div>

<!-- MAIN HEADER -->
<div id="header-sticky" class="header-main">
<div class="header-main-inner">

<!-- LOGO -->
<div class="logo">
    <a href="<?php echo $base_url; ?>index.php">
        <img src="assets/uploads/<?php echo $logo; ?>" alt="Logo" height="50">
    </a>
</div>

<!-- RIGHT SIDE -->
<div class="header-rightside-nav">

    <div class="sidebar-icon-nav">
        <ul class="list-none-ib">

            <!-- SEARCH -->
            <li><a id="search-overlay-menu-btn"><i class="fa fa-search"></i></a></li>

                                <!-- Whishlist-->
                              <li><a class="js_whishlist-btn"><i aria-hidden="true" class="fa fa-heart"></i> <span class="countTip"><?php echo $wishlist_count; ?></span>
                               </a></li>
                                 <!-- Whishlist-->
                               


            <!-- CART -->
            <li>
                <a id="sidebar_toggle_btn">
                    <div class="cart-icon">
                        <i class="fa fa-shopping-bag"></i>
                    </div>

                    <div class="cart-title">
                        <span class="cart-count"><?php echo $cart_count; ?></span> /
                        <span class="cart-price strong">₹<?php echo number_format($cart_total,2); ?></span>
                    </div>
                </a>
            </li>

        </ul>
    </div>

</div>

<!-- NAVIGATION -->
<nav class="navigation-menu">
<ul>

<li><a href="<?php echo $base_url; ?>index.php">Home</a></li>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_top_category WHERE show_on_menu=1");
$statement->execute();
$topCats = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($topCats as $top){
?>

<li>
<a href="<?php echo $base_url; ?>product-category.php?id=<?php echo $top['tcat_id']; ?>&type=top-category">
    <?php echo $top['tcat_name']; ?>
</a>

<ul class="nav-dropdown js-nav-dropdown">
<li class="container">
<ul class="row">

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_mid_category WHERE tcat_id=?");
$statement->execute([$top['tcat_id']]);
$midCats = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($midCats as $mid){
?>

<li class="nav-dropdown-grid">
<h6><?php echo $mid['mcat_name']; ?></h6>

<ul>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_end_category WHERE mcat_id=?");
$statement->execute([$mid['mcat_id']]);
$endCats = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($endCats as $end){
?>

<li>
<a href="<?php echo $base_url; ?>product-category.php?id=<?php echo $end['ecat_id']; ?>&type=end-category">
    <?php echo $end['ecat_name']; ?>
</a>
</li>

<?php } ?>

</ul>
</li>

<?php } ?>

</ul>
</li>
</ul>

</li>

<?php } ?>

<!--<li><a href="<?php echo $base_url; ?>about.php">About</a></li>-->
<!--<li><a href="<?php echo $base_url; ?>contact.php">Contact</a></li>-->

</ul>
</nav>

</div>
</div>

</header>

<!-- ================= CART SIDEBAR ================= -->
<section id="sidebar-right" class="sidebar-menu sidebar-right">
<div class="cart-sidebar-wrap">

<!-- HEADER -->
<div class="cart-widget-heading">
    <h4>Shopping Cart</h4>
    <a href="javascript:void(0)" id="sidebar_close_icon" class="close-icon-white"></a>
</div>

<div class="cart-widget-content">

<?php $mini_total = 0; ?>

<?php if(!isset($_SESSION['cart_p_id']) || count($_SESSION['cart_p_id']) == 0): ?>

<p>No items in cart</p>

<?php else: ?>

<ul class="cart-product-item">

<?php for($i=0;$i<count($_SESSION['cart_p_id']);$i++): 

$name  = $_SESSION['cart_p_name'][$i];
$photo = $_SESSION['cart_p_featured_photo'][$i];
$price = $_SESSION['cart_p_current_price'][$i];
$qty   = $_SESSION['cart_p_qty'][$i];

$mini_total += ($price * $qty);
?>

<li>

<a href="product.php?id=<?php echo $_SESSION['cart_p_id'][$i]; ?>" class="product-image">
    <img src="assets/uploads/<?php echo $photo; ?>" width="60">
</a>

<div class="product-content">
    <a class="product-link" href="product.php?id=<?php echo $_SESSION['cart_p_id'][$i]; ?>">
        <?php echo $name; ?>
    </a>

    <div class="cart-collateral">
        <?php echo $qty; ?> × ₹<?php echo $price; ?>
    </div>

    <!-- DELETE BUTTON -->
    <a class="product-remove remove-item" 
   data-id="<?php echo $_SESSION['cart_p_id'][$i]; ?>" 
   href="javascript:void(0)">
   <i class="fa fa-times-circle"></i>
</a>
</div>

</li>

<?php endfor; ?>

</ul>

<div class="cart-widget-footer">
    <h4 class="cart-total-hedding">
        Total : ₹<?php echo number_format($mini_total,2); ?>
    </h4>

    <div class="cart-action-buttons">
        <a href="cart.php" class="btn btn-md btn-gray">View Cart</a>
        <a href="checkout.php" class="btn btn-md btn-color">Checkout</a>
    </div>
</div>

<?php endif; ?>

</div>
</div>
</section>

<!-- IMPORTANT -->
<div class="sidebar_overlay"></div>

  <!-- Newsletter Popup ---------------------------------------------------->
    <section id="nlpopup" data-expires="30" data-delay="10">
        <!--Close Button-->
        <a href="javascript:void(0)" class="nlpopup_close nlpopup_close_icon">
            <img src="img/close-icon-white.png" alt="Newsletter Close" /></a>
        <!--End Close Button-->

        <h3 class="mb-40">Join Our Mailing List </h3>
        <p class="black mb-20">
            But I must explain to you how all this mistaken<br />
            idea of denouncing pleasure pain.
        </p>
        <form>
            <input class="input-md" name="footeremail" title="Enter Email Address.." placeholder="example@domain.com" type="email">
            <button class="btn btn-md btn-color">Subscribe</button>
        </form>
        <label class="mt-20">
            Sign up For Exclusive Updates, New Arrivals<br />
            And Insider-Only Discount.</label>
        <a class="nlpopup_close nlpopup_close_link mt-40">&#10006; Close</a>
    </section>
    <!-- Overlay -->
<!-- PAGE START -->
<div class="page-content-wraper">