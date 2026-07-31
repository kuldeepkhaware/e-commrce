<?php require_once('header.php'); ?>

<?php
if(isset($_POST['notify_btn'])){
    $email = $_POST['notify_email'];
    $product_id = $_GET['id'];

    $stmt = $pdo->prepare("INSERT INTO tbl_notify (product_id,email) VALUES (?,?)");
    $stmt->execute([$product_id,$email]);

    echo "<script>alert('We will notify you when product is available');</script>";
}

// 🔥 ADD TO CART LOGIC
if(isset($_POST['form_add_to_cart'])) {

    $p_id = $_POST['p_id']; // ✅ FIXED
    $p_name = $_POST['p_name'];
    $p_price = $_POST['p_current_price'];
    $p_qty = isset($_POST['p_qty']) ? intval($_POST['p_qty']) : 1; // ✅ SAFE
    $p_photo = $_POST['p_featured_photo'];

    if(!isset($_SESSION['cart_p_id'])) {
        $_SESSION['cart_p_id'] = [];
        $_SESSION['cart_p_name'] = [];
        $_SESSION['cart_p_qty'] = [];
        $_SESSION['cart_p_current_price'] = [];
        $_SESSION['cart_p_featured_photo'] = [];
    }

    $found = false;

    foreach($_SESSION['cart_p_id'] as $key => $value) {
        if($value == $p_id) {
            $_SESSION['cart_p_qty'][$key] += $p_qty;
            $found = true;
            break;
        }
    }

    if(!$found) {
        $_SESSION['cart_p_id'][] = $p_id;
        $_SESSION['cart_p_name'][] = $p_name;
        $_SESSION['cart_p_qty'][] = $p_qty;
        $_SESSION['cart_p_current_price'][] = $p_price;
        $_SESSION['cart_p_featured_photo'][] = $p_photo;
    }

    header('location: cart.php');
    exit;
}
?>

<?php
if(!isset($_REQUEST['id'])) {
    header('location: index.php');
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_id=?");
$statement->execute([$_REQUEST['id']]);
$product = $statement->fetch(PDO::FETCH_ASSOC);

if(!$product){
    header('location: index.php');
    exit;
}

// DATA
$p_id = $product['p_id'];
$p_name = $product['p_name'];
$p_old_price = $product['p_old_price'];
$p_current_price = $product['p_current_price'];
$p_featured_photo = $product['p_featured_photo'];
$p_description = $product['p_description'];
$p_short_description = $product['p_short_description'];
?>

<div class="page-content-wraper">

<section class="breadcrumb">
<div class="container">
<nav class="breadcrumb-link">
<a href="index.php">Home</a>
<span><?php echo $p_name; ?></span>
</nav>
</div>
</section>

<section class="content-page single-product-content">
<div class="container">
<div class="row">

<!-- LEFT -->
<div class="col-md-6">

<div class="product-page-image">

<div class="product-image-slider product-image-gallery">

<div class="item">
<a href="assets/uploads/<?php echo $p_featured_photo; ?>">
<img src="assets/uploads/<?php echo $p_featured_photo; ?>" class="img-responsive">
</a>
</div>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_product_photo WHERE p_id=?");
$statement->execute([$p_id]);
$photos = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($photos as $photo):
?>
<div class="item">
<a href="assets/uploads/product_photos/<?php echo $photo['photo']; ?>">
<img src="assets/uploads/product_photos/<?php echo $photo['photo']; ?>" class="img-responsive">
</a>
</div>
<?php endforeach; ?>

</div>

</div>

<div class="product-image-slider-thumbnails">
<div class="item">
<img src="assets/uploads/<?php echo $p_featured_photo; ?>">
</div>

<?php foreach($photos as $photo): ?>
<div class="item">
<img src="assets/uploads/product_photos/<?php echo $photo['photo']; ?>">
</div>
<?php endforeach; ?>
</div>

</div>

<!-- RIGHT -->
<div class="col-md-6">

<h2 class="product-title"><?php echo $p_name; ?></h2>

<div class="product-price">
<?php if($p_old_price!=''): ?>
<del>₹<?php echo $p_old_price; ?></del>
<?php endif; ?>
<span>₹<?php echo $p_current_price; ?></span>
</div>

<p class="product-description">
<?php echo $p_short_description; ?>
</p>

<form method="post" class="single-variation-wrap">

<!-- ✅ IMPORTANT HIDDEN -->
<input type="hidden" name="p_id" value="<?php echo $p_id; ?>">
<input type="hidden" name="p_name" value="<?php echo $p_name; ?>">
<input type="hidden" name="p_current_price" value="<?php echo $p_current_price; ?>">
<input type="hidden" name="p_featured_photo" value="<?php echo $p_featured_photo; ?>">

<!-- ✅ FIXED QUANTITY -->
<div class="product-quantity">
    <span data-value="+" class="quantity-btn quantityPlus"></span>

    <input class="quantity input-lg"
           step="1"
           min="1"
           max="99"
           name="p_qty"
           value="1"
           type="number" />

    <span data-value="-" class="quantity-btn quantityMinus"></span>
</div>


<!--<button type="submit" name="form_add_to_cart" class="btn btn-lg btn-black">-->
<!--<i class="fa fa-shopping-bag"></i> Add to cart-->
<!--</button>-->

<?php if((int)$product['p_qty'] == 0): ?>

    <form method="post">
        <input type="email" name="notify_email" placeholder="Enter email" required 
            style="padding:8px;margin-bottom:10px;width:200px;">
        
        <br>

        <button type="submit" name="notify_btn" class="btn btn-lg btn-black">
            Notify Me
        </button>
    </form>

<?php else: ?>

    <button type="submit" name="form_add_to_cart" class="btn btn-lg btn-black">
        <i class="fa fa-shopping-bag"></i> Add to cart
    </button>

<?php endif; ?>

</form>

</div>

</div>
</div>

<!-- DESCRIPTION -->
<!-- Product Content Tab -->
<div class="product-tabs-wrapper container">

<ul class="product-content-tabs nav nav-tabs" role="tablist">

<li class="nav-item">
<a class="active" href="#tab_description" data-toggle="tab">Description</a>
</li>

<li class="nav-item">
<a href="#tab_additional_information" data-toggle="tab">Additional Information</a>
</li>

<li class="nav-item">
<a href="#tab_reviews" data-toggle="tab">Reviews</a>
</li>

</ul>

<div class="product-content-Tabs_wraper tab-content container">

<!-- DESCRIPTION TAB -->
<div id="tab_description" class="tab-pane fade in active">

<h6 class="product-collapse-title" data-toggle="collapse" data-target="#desc-coll">Description</h6>

<div id="desc-coll" class="shop_description product-collapse collapse in container">

<div class="row">

<div class="col-md-6">
<p>
<?php echo $p_description; ?>
</p>
</div>

<div class="col-md-6">
<p>
<?php echo $p_description; ?>
</p>
</div>

</div>

</div>

</div>

<!-- ADDITIONAL INFO -->
<div id="tab_additional_information" class="tab-pane fade">

<h6 class="product-collapse-title" data-toggle="collapse" data-target="#info-coll">Additional Information</h6>

<div id="info-coll" class="product-collapse collapse container">

<table class="shop_attributes">
<tbody>
<tr>
<th>Price</th>
<td>₹<?php echo $p_current_price; ?></td>
</tr>

<tr>
<th>Product Name</th>
<td><?php echo $p_name; ?></td>
</tr>

<tr>
<th>Type</th>
<td>General Product</td>
</tr>
</tbody>
</table>

</div>

</div>

<!-- REVIEWS -->
<!--<div id="tab_reviews" class="tab-pane fade">-->

<!--<h6 class="product-collapse-title" data-toggle="collapse" data-target="#review-coll">Reviews</h6>-->

<!--<div id="review-coll" class="product-collapse collapse container">-->

<!--<p>No reviews yet.</p>-->

<!--</div>-->

<!--</div>-->
      <div id="tab_reviews" role="tabpanel" class="tab-pane fade">
                            <!-- Accordian Title -->
                            <h6 class="product-collapse-title" data-toggle="collapse" data-target="#tab_reviews-coll">Reviews (0)</h6>
                            <!-- End Accordian Title -->
                            <!-- Accordian Content -->
                            <div id="tab_reviews-coll" class=" product-collapse collapse container">
                                <div class="row">
                                    <div class="review-form-wrapper col-md-6">
                                        <h6 class="review-title">Add a Review </h6>
                                        <form class="comment-form">
                                            <div class="form-field-wrapper">
                                                <label>Your Rating</label>
                                                <p class="stars">
                                                    <span>
                                                        <a class="star-1" href="#">1</a>
                                                        <a class="star-2" href="#">2</a>
                                                        <a class="star-3" href="#">3</a>
                                                        <a class="star-4 active" href="#">4</a>
                                                        <a class="star-5" href="#">5</a>
                                                    </span>
                                                </p>
                                            </div>
                                            <div class="form-field-wrapper">
                                                <label>Your Review <span class="required">*</span></label>
                                                <textarea id="comment" class="form-full-width" name="comment" cols="45" rows="8" aria-required="true" required=""></textarea>
                                            </div>
                                            <div class="form-field-wrapper">
                                                <label>Name <span class="required">*</span></label>
                                                <input id="author" class="input-md form-full-width" name="author" value="" size="30" aria-required="true" required="" type="text">
                                            </div>
                                            <div class="form-field-wrapper">
                                                <label>Email <span class="required">*</span></label>
                                                <input id="email" class="input-md form-full-width" name="email" value="" size="30" aria-required="true" required="" type="email">
                                            </div>
                                            <div class="form-field-wrapper">
                                                <input name="submit" id="submit" class="submit btn btn-md btn-color" value="Submit" type="submit">
                                            </div>
                                        </form>
                                    </div>
                                    <div class="comments col-md-6">
                                        <h6 class="review-title">Customer Reviews</h6>
                                        <!--<p class="review-blank">There are no reviews yet.</p>-->
                                        <ul class="commentlist">
                                            <li id="comment-101" class="comment-101">
                                                <img src="img/avatar.jpg" class="avatar" alt="author" />
                                                <div class="comment-text">
                                                    <div class="star-rating" itemprop="reviewRating" itemscope="" itemtype="http://schema.org/Rating" title="Rated 4 out of 5">
                                                        <span style="width: 100%"></span>
                                                    </div>
                                                    <p class="meta">
                                                        <strong itemprop="author">Ekta Gupta</strong>
                                                        &nbsp;&mdash;&nbsp;
                                                    <time itemprop="datePublished" datetime="">March 25, 2026</time>
                                                    </p>
                                                    <div class="description" itemprop="description">
                                                        <p>Wow Amazing!</p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li id="102" class="comment-102">
                                                <img src="img/avatar.jpg" class="avatar" alt="author" />
                                                <div class="comment-text">
                                                    <div class="star-rating" itemprop="reviewRating" itemscope="" itemtype="http://schema.org/Rating" title="Rated 4 out of 5">
                                                        <span style="width: 80%"></span>
                                                    </div>
                                                    <p class="meta">
                                                        <strong itemprop="author">Jyoti </strong>
                                                        &nbsp;&mdash;&nbsp;
                                                    <time itemprop="datePublished" datetime="">April 14, 2026</time>
                                                    </p>
                                                    <div class="description" itemprop="description">
                                                        <p>Wow Special!</p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li id="comment-103" class="comment-103">
                                                <img src="img/avatar.jpg" class="avatar" alt="author" />
                                                <div class="comment-text">
                                                    <div class="star-rating" itemprop="reviewRating" itemscope="" itemtype="http://schema.org/Rating" title="Rated 4 out of 5">
                                                        <span style="width: 60%"></span>
                                                    </div>
                                                    <p class="meta">
                                                        <em>Your comment is awaiting approval</em>
                                                        <!-- <strong itemprop="author">Kerry</strong>
                                                    &nbsp;&mdash;&nbsp;
                                                    <time itemprop="datePublished" datetime="">march 19, 2016</time>-->
                                                    </p>
                                                    <div class="description" itemprop="description">
                                                        <p>When an unknown printer took a galley!</p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- End Accordian Content -->
                        </div>

</div>
</div>
<!-- RELATED -->
<div class="container product-carousel">
<h2 class="page-title">Related Products</h2>

<div id="new-tranding" class="product-item-4 owl-carousel owl-theme nf-carousel-theme1">

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_product ORDER BY RAND() LIMIT 6");
$statement->execute();
$related = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($related as $row):
?>

<div class="product-item">
    <div class="product-item-inner">

        <!-- IMAGE -->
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
                class="js_tooltip"
                data-mode="top"
                data-tip="Add To Cart"
                style="border:none;background:none;padding:0;cursor:pointer;">

                <i class="fa fa-shopping-bag"></i>

            </button>

        </form>

        <!-- WISHLIST -->
        <a href="#" class="js_tooltip" data-mode="top" data-tip="Add To Wishlist">
            <i class="fa fa-heart"></i>
        </a>

        <!-- QUICK VIEW -->
        <a href="product.php?id=<?php echo $row['p_id']; ?>" 
           class="js_tooltip" data-mode="top" data-tip="Quick View">
           <i class="fa fa-eye"></i>
        </a>

        </div>

    </div>

    <!-- DETAILS -->
    <div class="product-detail">

        <p class="product-title">
            <a href="product.php?id=<?php echo $row['p_id']; ?>">
                <?php echo $row['p_name']; ?>
            </a>
        </p>

        <h5 class="item-price">
            ₹<?php echo $row['p_current_price']; ?>
        </h5>

    </div>
</div>

<?php endforeach; ?>

</div>
</div>
</section>

</div>

<?php require_once('footer.php'); ?>