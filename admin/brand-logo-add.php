<?php require_once('header.php'); ?>

<?php
if(isset($_POST['submit'])){
    
    $photo = $_FILES['photo']['name'];
    $path = $_FILES['photo']['tmp_name'];
    $url = $_POST['url']; // ✅ URL add

    if($photo == ''){
        $error = "Image required!";
    } else {

        // URL auto fix (optional but recommended)
        if($url && !preg_match("~^(?:f|ht)tps?://~i", $url)) {
            $url = "http://" . $url;
        }

        $final_name = time().'_'.$photo;
        move_uploaded_file($path, '../assets/uploads/'.$final_name);

        // ✅ Insert with URL
        $stmt = $pdo->prepare("INSERT INTO brand_logos(photo, url) VALUES(?,?)");
        $stmt->execute([$final_name, $url]);

        header("Location: brand-logo-add.php?success=1");
        exit;
    }
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Add Brand Logo</h1>
    </div>
    <div class="content-header-right">
        <a href="brand-logo.php" class="btn btn-primary btn-sm">View All</a>
    </div>
</section>

<section class="content">
<div class="box box-info">
<div class="box-body">

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success">Saved Successfully</div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

<div class="form-group">
<label>Logo Image</label>
<input type="file" name="photo" class="form-control" required>
</div>

<div class="form-group">
    <label>Logo URL (optional)</label>
    <input type="text" name="url" class="form-control" placeholder="https://example.com">
</div>

<button type="submit" name="submit" class="btn btn-success">Save</button>

</form>

</div>
</div>
</section>

<?php require_once('footer.php'); ?>