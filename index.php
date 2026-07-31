<?php include 'header.php'; ?>


<?php
if(isset($_POST['subscribe'])){

    $email = $_POST['frmemail'];

    if(!empty($email)){

        $date = date("Y-m-d");
        $datetime = date("Y-m-d H:i:s");
        $hash = md5($email . time());

        // Duplicate check
        $statement = $pdo->prepare("SELECT * FROM tbl_subscriber WHERE subs_email=?");
        $statement->execute([$email]);

        if($statement->rowCount() > 0){
            echo "<script>alert('Email already subscribed!');</script>";
        } else {

            $statement = $pdo->prepare("INSERT INTO tbl_subscriber 
            (subs_email, subs_date, subs_date_time, subs_hash, subs_active) 
            VALUES (?,?,?,?,?)");

            $statement->execute([$email, $date, $datetime, $hash, 1]);

            // ✅ redirect after insert (important)
            header("Location: ".$_SERVER['PHP_SELF']."?success=1");
            exit;
        }
    }
}
?>

<?php
if(isset($_GET['success'])){
    echo "<script>alert('Subscribed Successfully!');</script>";
}
?>

        <!-- Page Content Wraper -->
        <div class="page-content-wraper">
            <!-- Intro -->
            <section id="intro" class="intro">

<div id="rev_slider_1078_1_wrapper" class="rev_slider_wrapper fullwidthbanner-container" data-source="gallery" style="background-color: transparent; padding: 0px;">

<div id="rev_slider_1078_1" class="rev_slider fullwidthabanner" style="display: none;" data-version="5.3.0.2">

<ul>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_slider");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$i=0;
foreach($result as $row){
$i++;
?>

<li class="dark-bg"
    data-index="rs-<?php echo $i; ?>"
    data-transition="random"
    data-slotamount="7"
    data-masterspeed="500"
    data-title="<?php echo $i; ?>">

<!-- SAME IMAGE UI -->
<img src="assets/uploads/<?php echo $row['photo']; ?>"
     alt=""
     class="rev-slidebg"
     data-bgposition="center center"
     data-bgfit="cover"
     data-bgrepeat="no-repeat"
     data-bgparallax="6" />

<!-- SAME HEADING UI -->
<h1 class="tp-caption NotGeneric-Title tp-resizeme text-center"
    style="letter-spacing:0px; line-height:60px;"
    data-x="140"
    data-y="center"
    data-voffset="-100"
    data-transform_in="y:50px;opacity:0;s:700;"
    data-start="500">
    <?php echo $row['heading']; ?>
</h1>

<!-- SAME SUBHEADING UI -->
<h3 class="tp-caption NotGeneric-Title tp-resizeme h3 normal text-center"
    data-x="195"
    data-y="center"
    data-voffset="0"
    data-transform_in="y:50px;opacity:0;s:700;"
    data-start="800">
    <?php echo $row['content']; ?>
</h3>

<!-- SAME BUTTON UI -->
<a href="<?php echo $row['button_url']; ?>"
   class="tp-caption NotGeneric-Title tp-resizeme btn btn-md btn-color"
   data-x="245"
   data-y="center"
   data-voffset="75"
   data-transform_in="y:50px;opacity:0;s:700;"
   data-start="1100">
   <?php echo $row['button_text']; ?>
</a>

</li>

<?php } ?>

</ul>

</div>
</div>

</section>
            <!-- End Intro -->

            <!-- Promo Box -->
            <section id="promo" class="section-padding-sm promo ">
                <div class="container">
                    <div class="promo-box row">
                        <?php
$statement = $pdo->prepare("SELECT * FROM tbl_service ORDER BY id ASC LIMIT 3");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<?php foreach($result as $row): ?>
<div class="col-md-4 mtb-sm-30 promo-item">
    
    <div class="icon">
    <img src="assets/uploads/<?= $row['photo']; ?>" 
         alt="<?= $row['title']; ?>" 
         style="width:100px;">
</div>

    <div class="info">
        <a href="#">
            <h6 class="normal"><?= $row['title']; ?></h6>
        </a>
        <p><?= $row['content']; ?></p>
    </div>

</div>
<?php endforeach; ?>
                    </div>
                </div>
            </section>
            <!-- End Promo Box -->

            <!-- Promo Banner -->
            <section id="promo-banner" class="section-padding-b">
                <div class="container">
                    <div class="row">
                        <!--Left Side-->
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-12 mb-30">
                                    <!-- banner No.1 -->
                                    <div class="promo-banner-wrap">
                                        <a href="#" class="promo-image-wrap">
                                            <img src="img/banner/promo-banner4.jpg" alt="Accesories" />
                                        </a>
                                    </div>


                                </div>
                                <div class="col-12 mb-sm-30">
                                    <!-- banner No.2 -->
                                    <div class="promo-banner-wrap">
                                        <a href="#" class="promo-image-wrap">
                                            <img src="img/banner/promo-banner3.jpg" alt="Accesories" />
                                        </a>
                                    </div>


                                </div>
                            </div>
                        </div>

                        <!--Right Side-->
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-12 mb-30">
                                    <!-- banner No.3 -->
                                    <div class="promo-banner-wrap">
                                        <a href="#" class="promo-image-wrap">
                                            <img src="img/banner/promo-banner2.jpg" alt="Accesories" />
                                        </a>
                                    </div>
                                </div>
                                <div class="col-12 mb-sm-30">
                                    <!-- banner No.4 -->
                                    <div class="promo-banner-wrap">
                                        <a href="#" class="promo-image-wrap">
                                            <img src="img/banner/promo-banner5.jpg" alt="Accesories" />
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End Promo Banner -->

          <!-- Product (Tab with Slider) -->
<!-- Product (Tab with Slider) -->
<section class="section-padding-b">
<div class="container">
    <h2 class="page-title">Top Interesting</h2>
</div>

<div class="container">

<ul class="product-filter nav" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" href="#latest" data-toggle="tab">New Product</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#best-sellar" data-toggle="tab">Best Sellar</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#features" data-toggle="tab">Features</a>
    </li>
</ul>

<div class="tab-content">

<!-- ================= NEW PRODUCT ================= -->
<div id="latest" class="tab-pane fade in active">

<div id="new-product" class="product-item-4 owl-carousel owl-theme nf-carousel-theme1">

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_product ORDER BY p_id DESC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row){
?>

<div class="product-item">
<div class="product-item-inner">

<div class="product-img-wrap">
<img src="assets/uploads/<?php echo $row['p_featured_photo']; ?>">
</div>

<div class="product-button">

<!-- ✅ ADD TO CART FIX -->
<form method="post" action="product.php?id=<?php echo $row['p_id']; ?>" style="display:inline;">
<input type="hidden" name="p_id" value="<?php echo $row['p_id']; ?>">
<input type="hidden" name="p_name" value="<?php echo $row['p_name']; ?>">
<input type="hidden" name="p_current_price" value="<?php echo $row['p_current_price']; ?>">
<input type="hidden" name="p_featured_photo" value="<?php echo $row['p_featured_photo']; ?>">
<input type="hidden" name="p_qty" value="1">

<button type="submit" name="form_add_to_cart" style="border:none;background:none;">
<i class="fa fa-shopping-bag"></i>
</button>
</form>

<a href="#"><i class="fa fa-heart"></i></a>
<a href="product.php?id=<?php echo $row['p_id']; ?>"><i class="fa fa-eye"></i></a>

</div>

</div>

<div class="product-detail">
<a class="tag" href="#"><?php echo $row['p_name']; ?></a>

<p class="product-title">
<a href="product.php?id=<?php echo $row['p_id']; ?>">
<?php echo $row['p_name']; ?>
</a>
</p>

<p class="product-description">
<?php echo substr($row['p_description'],0,80); ?>
</p>

<h5 class="item-price">₹<?php echo $row['p_current_price']; ?></h5>
</div>

</div>

<?php } ?>

</div>
</div>

<!-- ================= BEST SELLER ================= -->
<div id="best-sellar" class="tab-pane fade">

<div id="popular-product" class="product-item-4 owl-carousel owl-theme nf-carousel-theme1">

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_product ORDER BY p_total_view DESC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row){
?>

<div class="product-item">
<div class="product-item-inner">

<div class="product-img-wrap">
<img src="assets/uploads/<?php echo $row['p_featured_photo']; ?>">
</div>

<div class="product-button">

<form method="post" action="product.php?id=<?php echo $row['p_id']; ?>" style="display:inline;">
<input type="hidden" name="p_id" value="<?php echo $row['p_id']; ?>">
<input type="hidden" name="p_name" value="<?php echo $row['p_name']; ?>">
<input type="hidden" name="p_current_price" value="<?php echo $row['p_current_price']; ?>">
<input type="hidden" name="p_featured_photo" value="<?php echo $row['p_featured_photo']; ?>">
<input type="hidden" name="p_qty" value="1">

<button type="submit" name="form_add_to_cart" style="border:none;background:none;">
<i class="fa fa-shopping-bag"></i>
</button>
</form>

<a href="#"><i class="fa fa-heart"></i></a>
<a href="product.php?id=<?php echo $row['p_id']; ?>"><i class="fa fa-eye"></i></a>

</div>

</div>

<div class="product-detail">
<p class="product-title">
<a href="product.php?id=<?php echo $row['p_id']; ?>">
<?php echo $row['p_name']; ?>
</a>
</p>

<h5 class="item-price">₹<?php echo $row['p_current_price']; ?></h5>
</div>

</div>

<?php } ?>

</div>
</div>

<!-- ================= FEATURES ================= -->
<div id="features" class="tab-pane fade">

<div id="features-product" class="product-item-4 owl-carousel owl-theme nf-carousel-theme1">

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_is_featured=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row){
?>

<div class="product-item">
<div class="product-item-inner">

<div class="product-img-wrap">
<img src="assets/uploads/<?php echo $row['p_featured_photo']; ?>">
</div>

<div class="product-button">

<form method="post" action="product.php?id=<?php echo $row['p_id']; ?>" style="display:inline;">
<input type="hidden" name="p_id" value="<?php echo $row['p_id']; ?>">
<input type="hidden" name="p_name" value="<?php echo $row['p_name']; ?>">
<input type="hidden" name="p_current_price" value="<?php echo $row['p_current_price']; ?>">
<input type="hidden" name="p_featured_photo" value="<?php echo $row['p_featured_photo']; ?>">
<input type="hidden" name="p_qty" value="1">

<button type="submit" name="form_add_to_cart" style="border:none;background:none;">
<i class="fa fa-shopping-bag"></i>
</button>
</form>

<a href="#"><i class="fa fa-heart"></i></a>
<a href="product.php?id=<?php echo $row['p_id']; ?>"><i class="fa fa-eye"></i></a>

</div>

</div>

<div class="product-detail">
<p class="product-title">
<a href="product.php?id=<?php echo $row['p_id']; ?>">
<?php echo $row['p_name']; ?>
</a>
</p>

<h5 class="item-price">₹<?php echo $row['p_current_price']; ?></h5>
</div>

</div>

<?php } ?>

</div>
</div>

</div>
</div>
</section>
<!-- End Product -->
 <!-- Like & Share Banner -->
            <section id="like-share" class="like-share">
                <div class="container">
                    <div class="like-share-inner overlay-black40">
                        <h3>Like And Share Our Page for one time <span class="color">10%</span> Off</h3>
                        <ul class="social-icon">
                            <li><a href="http://facebook.com/" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                            <li><a href="https://plus.google.com/" target="_blank"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                            <li><a href="https://www.twitter.com/" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                            <li><a href="https://pinterest.com/" target="_blank"><i class="fa fa-pinterest-p" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>
                </div>
            </section>
            <!-- End Like & Share Banner -->
<!-- End Product -->

            <!-- Categories -->
           <section class="">
<div class="section-padding container-fluid bg-image text-center overlay-light90" data-background-img="img/bg/bg_5.jpg">
    <div class="container">
        <h2 class="page-title">Shop by Categories</h2>
    </div>
</div>

<div class="container container-margin-minus-t">
<div class="row">

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_top_category LIMIT 3");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row){
?>

<div class="col-md-4">
<div class="categories-box">

<div class="categories-image-wrap">

<?php if(!empty($row['tcat_photo'])): ?>
    <img src="assets/uploads/<?php echo $row['tcat_photo']; ?>" alt="">
<?php else: ?>
    <!-- fallback image -->
    <img src="img/categories/Categories_women.jpg" alt="">
<?php endif; ?>

</div>

<div class="categories-content">
<a href="product-category.php?id=<?php echo $row['tcat_id']; ?>&type=top-category">
<div class="categories-caption">
<h6 class="normal"><?php echo $row['tcat_name']; ?></h6>
</div>
</a>
</div>

</div>
</div>

<?php } ?>

</div>
</div>
</section>
            <!-- End Categories -->

            <!-- New Product -->
            <section class="section-padding">
<div class="container">
    <h2 class="page-title">New Trending</h2>
</div>

<div class="container">
<div id="new-tranding" class="product-item-4 owl-carousel owl-theme nf-carousel-theme1">

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_is_active=1 ORDER BY p_id DESC LIMIT 10");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row){
?>

<div class="product-item">
<div class="product-item-inner">

<div class="product-img-wrap">
<img src="assets/uploads/<?php echo $row['p_featured_photo']; ?>" alt="">
</div>

<div class="product-button">

<!-- ✅ ADD TO CART FIX -->
<form method="post" action="product.php?id=<?php echo $row['p_id']; ?>" style="display:inline;">
<input type="hidden" name="p_id" value="<?php echo $row['p_id']; ?>">
<input type="hidden" name="p_name" value="<?php echo $row['p_name']; ?>">
<input type="hidden" name="p_current_price" value="<?php echo $row['p_current_price']; ?>">
<input type="hidden" name="p_featured_photo" value="<?php echo $row['p_featured_photo']; ?>">
<input type="hidden" name="p_qty" value="1">

<button type="submit" name="form_add_to_cart" 
class="js_tooltip" data-tip="Add To Cart"
style="border:none;background:none;">
<i class="fa fa-shopping-bag"></i>
</button>
</form>

<!-- WISHLIST -->
<a href="#" class="js_tooltip" data-tip="Add To Wishlist">
<i class="fa fa-heart"></i></a>

<!-- QUICK VIEW -->
<a href="product.php?id=<?php echo $row['p_id']; ?>" class="js_tooltip" data-tip="Quick View">
<i class="fa fa-eye"></i></a>

</div>

</div>

<div class="product-detail">

<a class="tag" href="#">Category</a>

<p class="product-title">
<a href="product.php?id=<?php echo $row['p_id']; ?>">
<?php echo $row['p_name']; ?>
</a>
</p>

<!-- RATING -->
<div class="product-rating">
<div class="star-rating">
<?php
$t_rating = 0;
$statement1 = $pdo->prepare("SELECT * FROM tbl_rating WHERE p_id=?");
$statement1->execute([$row['p_id']]);
$tot_rating = $statement1->rowCount();

if($tot_rating == 0){
    $avg_rating = 0;
} else {
    $result1 = $statement1->fetchAll(PDO::FETCH_ASSOC);
    foreach($result1 as $row1){
        $t_rating += $row1['rating'];
    }
    $avg_rating = $t_rating/$tot_rating;
}

for($i=1;$i<=5;$i++){
    if($i <= $avg_rating){
        echo '<i class="fa fa-star"></i>';
    } else {
        echo '<i class="fa fa-star-o"></i>';
    }
}
?>
</div>

<a href="#" class="product-rating-count">
<span class="count"><?php echo $tot_rating; ?></span> Reviews
</a>

</div>

<!-- DESCRIPTION -->
<p class="product-description">
<?php echo substr($row['p_description'],0,100); ?>
</p>

<!-- PRICE -->
<h5 class="item-price">₹<?php echo $row['p_current_price']; ?></h5>

</div>
</div>

<?php } ?>

</div>
</div>
</section>
            <!-- End New Product -->

           

            <!-- Blog & News -->
           
            <!--...php section end..-->
           <section class="section-padding dark-bg container-fluid bg-image text-center overlay-black40" data-background-img="img/bg/bg_7.jpg" data-bg-position-x="center top">
    <div class="container newsletter section-padding-b">
        <h2 class="page-title">Subscribe To Newsletter</h2>

        <form name="form-newsletter" class="newsletter-from" id="form-newsletter" method="post">
            <div class="form-input">
                <input class="input-lg" name="frmemail" id="frmemail" 
                placeholder="Enter Email Address..." 
                type="email" required>
            </div>

            <button type="submit" name="subscribe" class="btn btn-lg btn-color">
                Sign Up
            </button>
        </form>

        <p class="italic">Sign up For Exclusive Updates, New Arrivals And Insider-Only Discount.</p>
    </div>
</section>

            <!-- Newsletter -->

            <!-- About blocks -->
            <section class="">
                <div class="container container-margin-minus-t">
                    <div class="home-about-blocks">
                        <div class="col-12 about-blocks-wrap">
                            <div class="row">
                                <!--Customer Say-->
                                <!--Customer Say-->
<div class="col-sm-6 col-md-6 customer-say">
    <div class="about-box-inner">
        <h4 class="mb-25">Customer Say</h4>

        <!--Customer Carousel-->
        <div class="testimonials-carousel owl-carousel owl-theme nf-carousel-theme1">

            <?php
            $statement = $pdo->prepare("SELECT * FROM testimonials WHERE status=1 ORDER BY id DESC");
            $statement->execute();
            $result = $statement->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as $row) {
            ?>
                <div class="product-item">
                    <p class="large quotes">
                        <?= htmlspecialchars($row['message']); ?>
                    </p>
                    <h6 class="quotes-people">
                        - <?= htmlspecialchars($row['name']); ?> (<?= htmlspecialchars($row['company']); ?>)
                    </h6>
                </div>
            <?php } ?>

        </div>
        <!--End Customer Carousel-->

    </div>
</div>
<!--End Customer Say-->
                               <!--Customer Say-->
                               
                                <!--About Shop-->
                                <?php
$statement = $pdo->prepare("SELECT about_meta_title, about_meta_description FROM tbl_page LIMIT 1");
$statement->execute();
$page = $statement->fetch(PDO::FETCH_ASSOC);
?>
                               <div class="col-sm-6 col-md-6 about-shop">
    <div class="about-box-inner">

        <h4 class="mb-25"><?= $page['about_meta_title']; ?></h4>

        <p class="mb-20">
            <?= $page['about_meta_description']; ?>
        </p>

        <a href="about.php" class="btn btn-xs btn-black">
            More <i class="fa fa-angle-right right"></i>
        </a>

    </div>
</div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End About blocks -->

            <!-- Brnad Logo -->
           <section id="brand-logo" class="section-padding brand-logo">
    <div class="container">

        <ul class="list-none-ib brand-logo-carousel owl-carousel owl-theme">

            <?php
            $statement = $pdo->prepare("SELECT * FROM brand_logos WHERE status=1 ORDER BY id DESC");
            $statement->execute();
            $result = $statement->fetchAll(PDO::FETCH_ASSOC);

            foreach($result as $row){
            ?>

               <li class="brand-item" style="display:flex; align-items:center; justify-content:center; height:80px; padding:10px;">

    <?php if(!empty($row['URL'])): ?>
        <a href="<?php echo htmlspecialchars($row['URL']); ?>" target="_blank">
            <img src="assets/uploads/<?php echo htmlspecialchars($row['photo']); ?>" 
                 alt="brand"
                 style="max-height:60px; width:auto;">
        </a>
    <?php else: ?>
        <a href="#">
            <img src="assets/uploads/<?php echo htmlspecialchars($row['photo']); ?>" 
                 alt="brand"
                 style="max-height:60px; width:auto;">
        </a>
    <?php endif; ?>

</li>

            <?php } ?>

        </ul>

    </div>
</section>
            <!-- End Brnad Logo -->

            <!-- Instagram -->
            <section class="section-padding instagram bg-gray">
                <div class="container text-center">
                    <h2 class="page-title">Philos on Instagram</h2>
                    <p class="">Follow Us <a class="strong" href="#">@MayShop</a></p>
                </div>
                <div class="container">
                    <ul class="intagram-feed">
                        <li>
                            <a href="#">
                                <img src="img/instagram/insta-1.jpg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img src="img/instagram/insta-2.jpg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img src="img/instagram/insta-3.jpg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img src="img/instagram/insta-4.jpg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img src="img/instagram/insta-5.jpg" alt="">
                            </a>
                        </li>
                    </ul>
                </div>
            </section>
            <!-- End Instagram -->
        </div>
        <!-- End Page Content Wraper -->

        <?php include 'footer.php'; ?>
