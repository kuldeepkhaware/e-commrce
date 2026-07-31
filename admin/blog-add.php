<?php require_once('header.php'); ?>

<?php
if(isset($_POST['form1'])) {

    $title = $_POST['blog_title'];
    $content = $_POST['blog_content'];

    $photo = $_FILES['blog_photo']['name'];
    $tmp = $_FILES['blog_photo']['tmp_name'];

    $final_name = 'blog-'.time().'.jpg';
    move_uploaded_file($tmp, '../assets/uploads/'.$final_name);

    $statement = $pdo->prepare("INSERT INTO tbl_blog (blog_title, blog_content, blog_photo, blog_date) VALUES (?,?,?,NOW())");
    $statement->execute([$title,$content,$final_name]);

    $success_message = "Blog Added Successfully";
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Add Blog</h1>
    </div>
    <div class="content-header-right">
        <a href="blog.php" class="btn btn-primary btn-sm">View All</a>
    </div>
</section>

<section class="content">

<div class="row">
<div class="col-md-12">

<?php if(isset($success_message)): ?>
<div class="callout callout-success">
    <p><?php echo $success_message; ?></p>
</div>
<?php endif; ?>

<form class="form-horizontal" method="post" enctype="multipart/form-data">

<div class="box box-info">
<div class="box-body">

<!-- TITLE -->
<div class="form-group">
    <label class="col-sm-2 control-label">Blog Title *</label>
    <div class="col-sm-6">
        <input type="text" name="blog_title" class="form-control" required>
    </div>
</div>

<!-- CONTENT -->
<div class="form-group">
    <label class="col-sm-2 control-label">Content *</label>
    <div class="col-sm-8">
        <textarea name="blog_content" id="editor" class="form-control" rows="6"></textarea>
    </div>
</div>

<!-- IMAGE -->
<div class="form-group">
    <label class="col-sm-2 control-label">Photo *</label>
    <div class="col-sm-4">
        <input type="file" name="blog_photo" required>
    </div>
</div>

<!-- BUTTON -->
<div class="form-group">
    <label class="col-sm-2 control-label"></label>
    <div class="col-sm-6">
        <button type="submit" name="form1" class="btn btn-success">
            <i class="fa fa-plus"></i> Add Blog
        </button>
    </div>
</div>

</div>
</div>

</form>

</div>
</div>

</section>

<?php require_once('footer.php'); ?>