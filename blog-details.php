<?php require_once(__DIR__ . '/header.php'); ?>

<?php
if(!isset($_GET['id'])){
    header('location: index.php');
    exit;
}

$id = $_GET['id'];

// FETCH BLOG
$statement = $pdo->prepare("SELECT * FROM tbl_blog WHERE blog_id=?");
$statement->execute([$id]);
$blog = $statement->fetch(PDO::FETCH_ASSOC);

if(!$blog){
    header('location: index.php');
    exit;
}
?>

<!-- PAGE CONTENT -->
<section class="content-page">
    <div class="container">
        <div class="row">

            <!-- BLOG LEFT -->
            <div class="col-md-9 blog-single style-1">

                <div class="blog-box">

                    <!-- IMAGE -->
                    <div class="blog-img-wrap">
                        <img src="assets/uploads/<?php echo $blog['blog_photo']; ?>" alt="">
                    </div>

                    <!-- CONTENT -->
                    <div class="blog-box-content">
                        <div class="blog-box-content-inner">

                            <!-- TITLE -->
                            <h4 class="blog-title">
                                <?php echo $blog['blog_title']; ?>
                            </h4>

                            <!-- META -->
                            <p class="info">
                                <span>by <a href="#">Admin</a></span>
                                <span><?php echo date('d M Y', strtotime($blog['blog_date'])); ?></span>
                            </p>

                            <!-- DESCRIPTION -->
                            <div class="blog-description-content">
                                <?php echo $blog['blog_content']; ?>
                            </div>

                        </div>
                    </div>

                </div>

            </div>

            <!-- SIDEBAR RIGHT -->
            <div class="sidebar-container col-md-3">

                <!-- RECENT POSTS -->
                <div class="widget-sidebar widget-product">
                    <h6 class="widget-title">Recent Posts</h6>
                    <ul class="widget-content">

                    <?php
                    $stmt = $pdo->prepare("SELECT * FROM tbl_blog ORDER BY blog_id DESC LIMIT 3");
                    $stmt->execute();
                    $recent = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach($recent as $row):
                    ?>

                        <li>
                            <a class="product-img" href="blog-details.php?id=<?php echo $row['blog_id']; ?>">
                                <img src="assets/uploads/<?php echo $row['blog_photo']; ?>" alt="">
                            </a>
                            <div class="product-content">
                                <a class="product-link" href="blog-details.php?id=<?php echo $row['blog_id']; ?>">
                                    <?php echo $row['blog_title']; ?>
                                </a>
                                <span class="date-description">
                                    <?php echo date('d M Y', strtotime($row['blog_date'])); ?>
                                </span>
                            </div>
                        </li>

                    <?php endforeach; ?>

                    </ul>
                </div>

            </div>

        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>