
        <!-- Footer Section -------------->
     <footer class="footer section-padding">

<!-- Footer Info -->
<div class="container">
<div class="row">

<!-- ABOUT -->
<div class="col-lg-3 col-md-12 col-sm-12 mb-sm-45">
<div class="footer-block about-us-block">

<?php
$setting = $pdo->query("SELECT * FROM tbl_footer_settings LIMIT 1")->fetch();
$about   = $pdo->query("SELECT * FROM tbl_footer_about LIMIT 1")->fetch();
?>

<img src="img/<?= $setting['logo']; ?>" width="125" alt="">
<p><?= $about['content']; ?></p>

<ul class="footer-social-icon list-none-ib">
<?php
$social = $pdo->query("SELECT * FROM tbl_social2 WHERE status=1")->fetchAll();
foreach($social as $row){
?>
<li>
<a href="<?= $row['url']; ?>" target="_blank">
<i class="fa <?= $row['icon']; ?>"></i>
</a>
</li>
<?php } ?>
</ul>

</div>
</div>

<!-- INFORMATION -->
<div class="col-lg-2 col-md-4 col-sm-4 mb-sm-45">
<div class="footer-block information-block">
<h6>Information</h6>

<ul>
<?php
$info = $pdo->prepare("SELECT * FROM tbl_footer_links WHERE section=? AND status=1");
$info->execute(['information']);
$info = $info->fetchAll(PDO::FETCH_ASSOC);

foreach($info as $row){
    echo '<li><a href="'.$row['url'].'">'.$row['title'].'</a></li>';
}
?>
</ul>

</div>
</div>

<!-- OUR LINKS -->
<div class="col-lg-2 col-md-4 col-sm-4 mb-sm-45">
<div class="footer-block links-block">
<h6>Our Links</h6>

<ul>
    
<?php
$links = $pdo->prepare("SELECT * FROM tbl_footer_links WHERE section=? AND status=1");
$links->execute(['our_links']);
$links = $links->fetchAll(PDO::FETCH_ASSOC);

foreach($links as $row){
    echo '<li><a href="'.$row['url'].'">'.$row['title'].'</a></li>';
}
?>
</ul>

</div>
</div>

<!-- EXTRA -->
<div class="col-lg-2 col-md-4 col-sm-4 mb-sm-45">
<div class="footer-block extra-block">
<h6>Extra</h6>

<ul>
<?php
$extra = $pdo->prepare("SELECT * FROM tbl_footer_links WHERE section=? AND status=1");
$extra->execute(['extra']);
$extra = $extra->fetchAll(PDO::FETCH_ASSOC);

foreach($extra as $row){
    echo '<li><a href="'.$row['url'].'">'.$row['title'].'</a></li>';
}
?>
</ul>

</div>
</div>

<!-- CONTACT -->
<div class="col-lg-3 col-md-12 col-sm-12">
<div class="footer-block contact-block">
<h6>Contact</h6>

<?php
$contact = $pdo->query("SELECT * FROM tbl_footer_contact LIMIT 1")->fetch();
?>

<ul>
<li><i class="fa fa-map-marker"></i><?= $contact['address']; ?></li>

<li>
<i class="fa fa-envelope"></i>
<a href="mailto:<?= $contact['email']; ?>">
<?= $contact['email']; ?>
</a>
</li>

<li><i class="fa fa-phone"></i><?= $contact['phone']; ?></li>
<li><i class="fa fa-fax"></i><?= $contact['phone']; ?></li>
</ul>

</div>
</div>

</div>
</div>

<!-- Newsletter -->
<!--<div class="container">-->
<!--<div class="footer-newsletter">-->
<!--<h4>Subscribe Newsletter</h4>-->

<!--<form id="form-newsletter">-->
<!--<input class="input-md fancy" id="email"-->
<!--placeholder="Enter Email Address.." type="email">-->

<!--<button type="submit" class="btn btn-md btn-color fancy">Sign Up</button>-->
<!--</form>-->

<!--<p id="msg"></p>-->

<!--</div>-->
<!--</div>-->

<!-- Copyright -->
<div class="container">
<div class="copyrights">

<p class="copyright">
<?= $setting['copyright']; ?>
</p>

<p class="payment">
<img src="img/payment_logos.png" alt="payment">
</p>

</div>
</div>

</footer>
        <!-- End Footer Section -------------->

    </div>
    <!-- End wrapper =============================-->

    <!--==========================================-->
    <!-- JAVASCRIPT -->
    <!--==========================================-->
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/plugins/jquery-ui.js"></script>
    <!-- jquery library js -->
    <script type="text/javascript" src="js/plugins/modernizr.js"></script>
    <!--modernizr Js-->
    <script type="text/javascript" src="plugins/rev_slider/js/jquery.themepunch.revolution.min.js"></script>
    <script type="text/javascript" src="plugins/rev_slider/js/jquery.themepunch.tools.min.js"></script>
    <script type="text/javascript" src="plugins/rev_slider/js/revolution.extension.navigation.min.js"></script>
    <script type="text/javascript" src="plugins/rev_slider/js/revolution.extension.parallax.min.js"></script>
    <script type="text/javascript" src="plugins/rev_slider/js/revolution.extension.slideanims.min.js"></script>
    <script type="text/javascript" src="plugins/rev_slider/js/revolution.extension.layeranimation.min.js"></script>
    <!--Slider Revolution Js File-->
    <script type="text/javascript" src="js/plugins/tether.min.js"></script>
    <!--Bootstrap tooltips require Tether (Tether Js)-->
    <script type="text/javascript" src="js/plugins/bootstrap.min.js"></script>
    <!-- bootstrap js -->
    <script type="text/javascript" src="js/plugins/owl.carousel.js"></script>
    <!-- OWL carousel js -->
    <script type="text/javascript" src="js/plugins/slick.js"></script>
    <!-- Slick Slider js -->
    <script type="text/javascript" src="js/plugins/plugins-all.js"></script>
    <!-- Plugins All js -->
    <script type="text/javascript" src="js/custom.js"></script>
    <!-- custom js -->
    <!-- end jquery -->


<script>
$(document).ready(function(){

    $(".remove-item").click(function(){

        var id = $(this).data("id");
        var el = $(this).closest("li");

        $.ajax({
            url: "cart-delete-ajax.php",
            type: "POST",
            data: { id: id },
            success: function(res){

                // remove item from UI
                el.fadeOut(300, function(){
                    $(this).remove();
                });

                // update total (optional)
                $("#cart-total").html(res);

            }
        });

    });

});
</script>

</body>
</html>
