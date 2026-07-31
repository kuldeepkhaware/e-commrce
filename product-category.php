<?php require_once('header.php'); ?>

<?php
$cat_id = $_GET['id'] ?? 1;

// CATEGORY
$statement = $pdo->prepare("SELECT * FROM tbl_end_category WHERE ecat_id=?");
$statement->execute([$cat_id]);
$cat = $statement->fetch(PDO::FETCH_ASSOC);
$category_name = $cat['ecat_name'] ?? 'Products';

// PRODUCTS
$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE ecat_id=? AND p_is_active=1");
$statement->execute([$cat_id]);
$products = $statement->fetchAll(PDO::FETCH_ASSOC);
$total_product = count($products);
?>

<div class="page-content-wraper">

<!-- BREADCRUMB -->

<section class="breadcrumb">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="breadcrumb-link">
                    <a href="index.php">Home</a>
                    <span><?php echo $category_name; ?></span>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- MAIN -->

<section class="content-page">
<div class="container">
<div class="row">

<!-- PRODUCT CONTENT (RIGHT) -->

<div class="col-md-9 push-md-3">

<div class="list-page-title">
<h2><?php echo $category_name; ?> <small><?php echo $total_product; ?> Products</small></h2>
</div>

<!-- FILTER BAR -->

<div class="product-filter-content">
<div class="product-filter-content-inner">

<div class="product-filter-dropdown-btn">
<a class="btn btn-sm btn-gray"><i class="fa fa-bars"></i> Filter</a>
</div>

<form class="product-sort-by">
<label>Sort By</label>
<select class="nice-select-box">
<option>Default sorting</option>
<option>Price low to high</option>
<option>Price high to low</option>
</select>
</form>

<form class="product-show">
<label>Show</label>
<select class="nice-select-box">
<option>15</option>
<option>30</option>
</select>
</form>

<div class="product-view-switcher">
<label>View</label>
<div class="product-view-icon product-grid-switcher product-view-icon-active">
<i class="fa fa-th"></i>
</div>
<div class="product-view-icon product-list-switcher">
<i class="fa fa-th-list"></i>
</div>
</div>

</div>
</div>

<!-- PRODUCT GRID -->

<div class="row product-list-item">

<?php foreach($products as $row): ?>

<div class="product-item-element col-sm-6 col-md-6 col-lg-4">

<div class="product-item">

<div class="product-item-inner">
<div class="product-img-wrap">
<img src="assets/uploads/<?php echo $row['p_featured_photo']; ?>" alt="">
</div>

      <div class="product-button">
         <div class="product-button">

<!-- ADD TO CART -->
<a href="cart.php?id=<?php echo $row['p_id']; ?>"
   class="js_tooltip"
   data-mode="top"
   data-tip="Add To Cart">
    <i class="fa fa-shopping-bag"></i>
</a>

<!-- WISHLIST -->
<a href="wishlist.php?id=<?php echo $row['p_id']; ?>"
   class="js_tooltip"
   data-mode="top"
   data-tip="Add To Wishlist">
    <i class="fa fa-heart"></i>
</a>

<!-- QUICK VIEW -->
<a href="product.php?id=<?php echo $row['p_id']; ?>"
   class="js_tooltip"
   data-mode="top"
   data-tip="Quick View">
    <i class="fa fa-eye"></i>
</a>


</div>

     </div>


</div>

<div class="product-detail">
<a class="tag" href="#">Fashion</a>

<p class="product-title">
<?php echo $row['p_name']; ?>
</p>

<div class="product-rating">
<div class="star-rating">
<span style="width:80%"></span>
</div>
</div>

<h5 class="item-price">
₹<?php echo $row['p_current_price']; ?>
<?php if($row['p_old_price']!=''): ?>
<del>₹<?php echo $row['p_old_price']; ?></del>
<?php endif; ?>
</h5>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

<!-- SIDEBAR (LEFT SAME TEMPLATE) -->

   <!-- Sidebar -->
                        <div class="sidebar-container col-md-3 pull-md-9">

                            <!-- Categories -->

   <div class="widget-sidebar">
    <h6 class="widget-title">Shop Categories</h6>


<ul class="widget-content widget-product-categories jq-accordian">

    <?php
    $statement = $pdo->prepare("SELECT * FROM tbl_top_category ORDER BY tcat_name ASC");
    $statement->execute();
    $topCategories = $statement->fetchAll(PDO::FETCH_ASSOC);

    foreach($topCategories as $top){
    ?>

    <li>
        <a href="#"><?php echo $top['tcat_name']; ?></a>

        <?php
        $statement1 = $pdo->prepare("SELECT * FROM tbl_mid_category WHERE tcat_id=? ORDER BY mcat_name ASC");
        $statement1->execute([$top['tcat_id']]);
        $midCategories = $statement1->fetchAll(PDO::FETCH_ASSOC);

        if(count($midCategories) > 0){
        ?>
        <ul class="children">

            <?php foreach($midCategories as $mid){ ?>

            <li>
                <a href="#"><?php echo $mid['mcat_name']; ?></a>

                <?php
                $statement2 = $pdo->prepare("SELECT * FROM tbl_end_category WHERE mcat_id=? ORDER BY ecat_name ASC");
                $statement2->execute([$mid['mcat_id']]);
                $endCategories = $statement2->fetchAll(PDO::FETCH_ASSOC);

                if(count($endCategories) > 0){
                ?>
                <ul class="children">

                    <?php foreach($endCategories as $end){ ?>
                    <li>
                        <a href="product-category.php?ecat_id=<?php echo $end['ecat_id']; ?>">
                            <?php echo $end['ecat_name']; ?>
                        </a>
                    </li>
                    <?php } ?>

                </ul>
                <?php } ?>

            </li>

            <?php } ?>

        </ul>
        <?php } ?>

    </li>

    <?php } ?>

</ul>


</div>

                           <!-- Categories end-->





                           <!-- Filter By Price -->

<!-- Filter By Price -->

<div class="widget-sidebar widget-price-range">
    <h6 class="widget-title">Filter By Price</h6>

<?php
// DB से min / max price
$statement = $pdo->prepare("SELECT MIN(p_current_price) as min_price, MAX(p_current_price) as max_price FROM tbl_product");
$statement->execute();
$price = $statement->fetch(PDO::FETCH_ASSOC);

$min_price = floor($price['min_price']);
$max_price = ceil($price['max_price']);

// GET values
$selected_min = isset($_GET['price_range_min']) ? $_GET['price_range_min'] : $min_price;
$selected_max = isset($_GET['price_range_max']) ? $_GET['price_range_max'] : $max_price;

// FIX: order 
if($selected_min > $selected_max){
    $temp = $selected_min;
    $selected_min = $selected_max;
    $selected_max = $temp;
}
?>

<form class="widget-content" method="get">

    <div class="price-range-slider"></div>

    <div class="price-range-amount">

        <input id="price_range_min"
               name="price_range_min"
               value="RS:<?php echo $selected_min; ?>"
               data-min="<?php echo $min_price; ?>"
               type="text"
               style="display: none;">

        <input id="price_range_max"
               name="price_range_max"
               value="<?php echo $selected_max; ?>"
               data-max="<?php echo $max_price; ?>"
               type="text"
               style="display: none;">

        <div id="price-range-from-to"></div>

    </div>

    <button class="btn btn-xs btn-black pull-right" type="submit">Filter</button>

</form>


</div>
<!-- End -->




                            <!-- Filter By Color -->
                            <!--<div class="widget-sidebar widget-filter-color">-->
                            <!--    <h6 class="widget-title">Filter By Color</h6>-->
                            <!--    <ul class="widget-content">-->
                            <!--        <li>-->
                            <!--            <a href="#">-->
                            <!--                <div class="filter-color-switcher"><span style="background-color: #ff4040"></span></div>-->
                            <!--                Red</a>-->
                            <!--            <span class="color-count">(9)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">-->
                            <!--                <div class="filter-color-switcher"><span style="background-color: #000"></span></div>-->
                            <!--                Black</a>-->
                            <!--            <span class="color-count">(112)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">-->
                            <!--                <div class="filter-color-switcher"><span style="background-color: #ff9000"></span></div>-->
                            <!--                Orange</a>-->
                            <!--            <span class="color-count">(56)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">-->
                            <!--                <div class="filter-color-switcher"><span style="background-color: #ffcf3d"></span></div>-->
                            <!--                Yellow</a>-->
                            <!--            <span class="color-count">(24)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">-->
                            <!--                <div class="filter-color-switcher"><span style="background-color: #55b0da"></span></div>-->
                            <!--                Blue</a>-->
                            <!--            <span class="color-count">(18)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">-->
                            <!--                <div class="filter-color-switcher"><span style="background-color: #9ada55"></span></div>-->
                            <!--                Green</a>-->
                            <!--            <span class="color-count">(72)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">-->
                            <!--                <div class="filter-color-switcher"><span style="background-color: #7a463b"></span></div>-->
                            <!--                Brown</a>-->
                            <!--            <span class="color-count">(5)</span>-->
                            <!--        </li>-->
                            <!--    </ul>-->
                            <!--</div>-->

                            <!-- Filter By Size -->
                            <!--<div class="widget-sidebar widget-filter-size">-->
                            <!--    <h6 class="widget-title">Filter By Size</h6>-->
                            <!--    <ul class="widget-content">-->
                            <!--        <li>-->
                            <!--            <a href="#">L</a>-->
                            <!--            <span>(24)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">M</a>-->
                            <!--            <span>(34)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">S</a>-->
                            <!--            <span>(45)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">X</a>-->
                            <!--            <span>(102)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">XL</a>-->
                            <!--            <span>(60)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">XS</a>-->
                            <!--            <span>(78)</span>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">XXL</a>-->
                            <!--            <span>(35)</span>-->
                            <!--        </li>-->
                            <!--    </ul>-->
                            <!--</div>-->

                            <!-- Filter By Tag -->
                            <!--<div class="widget-sidebar widget-filter-tag">-->
                            <!--    <h6 class="widget-title">Popular Tag</h6>-->
                            <!--    <ul class="widget-content">-->
                            <!--        <li>-->
                            <!--            <a href="#">Shirt</a>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">Bag</a>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">Vintage</a>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">Sweaters</a>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">t-shirt</a>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">white</a>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">Black</a>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">New</a>-->
                            <!--        </li>-->
                            <!--        <li>-->
                            <!--            <a href="#">Popular</a>-->
                            <!--        </li>-->
                            <!--    </ul>-->
                            <!--</div>-->

                            <!-- Widget Product -->
                           <!-- Widget Product -->

<div class="widget-sidebar widget-product">
    <h6 class="widget-title">Popular Product</h6>
    <ul class="widget-content">


    <?php
    // Popular products (latest / top viewed / random)
    $statement = $pdo->prepare("SELECT * FROM tbl_product ORDER BY p_id DESC LIMIT 3");
    $statement->execute();
    $products = $statement->fetchAll(PDO::FETCH_ASSOC);

    foreach($products as $row){
        
        // rating (assume 0–5 stored)
        $rating = isset($row['p_rating']) ? $row['p_rating'] : 4;
        $rating_percent = ($rating / 5) * 100;
    ?>

    <!--Item-->
    <li>
        <a class="product-img" href="product.php?id=<?php echo $row['p_id']; ?>">
            <img src="assets/uploads/<?php echo $row['p_featured_photo']; ?>" alt="">
        </a>
        <div class="product-content">
            <a class="product-link" href="product.php?id=<?php echo $row['p_id']; ?>">
                <?php echo $row['p_name']; ?>
            </a>
            <div class="star-rating">
                <span style="width: <?php echo $rating_percent; ?>%;"></span>
            </div>
            <span class="product-amount">₹<?php echo number_format($row['p_current_price'],2); ?></span>
        </div>
    </li>

    <?php } ?>

</ul>

</div>

<!-- Banner -->

<div class="widget-sidebar widget-banner">
    <?php
    // banner image DB से (optional)
    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $setting = $statement->fetch(PDO::FETCH_ASSOC);
    ?>


                <div class="widget-sidebar widget-banner">
                                <a href="#" class="banner-image-wrap">
                                    <img src="img/banner/banner_115146.jpg" alt="" />
                                </a>
                            </div>


</div>


                        </div>
                        <!-- End Sidebar -->

</div>
</div>
</section>

</div>

<style>
.product-img-wrap img {
width:100%;
height:300px;
object-fit:cover;
}
</style>

<?php require_once('footer.php'); ?>
