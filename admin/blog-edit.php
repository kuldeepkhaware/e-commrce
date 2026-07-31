<?php require_once('header.php'); ?>

<?php
if(!isset($_GET['id'])) {
    header('location: blog.php');
    exit;
}

$id = $_GET['id'];

// FETCH DATA
$statement = $pdo->prepare("SELECT * FROM tbl_blog WHERE blog_id=?");
$statement->execute([$id]);
$row = $statement->fetch(PDO::FETCH_ASSOC);

if(!$row) {
    header('location: blog.php');
    exit;
}

$blog_title   = $row['blog_title'];
$blog_content = $row['blog_content'];
$blog_photo   = $row['blog_photo'];


// UPDATE
if(isset($_POST['form1'])) {

    $title   = $_POST['blog_title'];
    $content = $_POST['blog_content'];

    if($_FILES['blog_photo']['name'] != '') {

        $ext = pathinfo($_FILES['blog_photo']['name'], PATHINFO_EXTENSION);
        $final_name = 'blog-'.time().'.'.$ext;

        move_uploaded_file($_FILES['blog_photo']['tmp_name'], '../assets/uploads/'.$final_name);

        $statement = $pdo->prepare("UPDATE tbl_blog SET blog_title=?, blog_content=?, blog_photo=? WHERE blog_id=?");
        $statement->execute([$title,$content,$final_name,$id]);

    } else {

        $statement = $pdo->prepare("UPDATE tbl_blog SET blog_title=?, blog_content=? WHERE blog_id=?");
        $statement->execute([$title,$content,$id]);
    }

    $success_message = "Blog Updated Successfully";

    // 🔥 reload updated data
    $statement = $pdo->prepare("SELECT * FROM tbl_blog WHERE blog_id=?");
    $statement->execute([$id]);
    $row = $statement->fetch(PDO::FETCH_ASSOC);

    $blog_title   = $row['blog_title'];
    $blog_content = $row['blog_content'];
    $blog_photo   = $row['blog_photo'];
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Edit Blog</h1>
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
        <input type="text" name="blog_title" class="form-control" value="<?php echo $blog_title; ?>" required>
    </div>
</div>

<!-- CONTENT -->
<div class="form-group">
    <label class="col-sm-2 control-label">Content *</label>
    <div class="col-sm-8">
        <textarea name="blog_content" id="editor" class="form-control"><?php echo $blog_content; ?></textarea>
    </div>
</div>

<!-- EXISTING IMAGE -->
<div class="form-group">
    <label class="col-sm-2 control-label">Existing Photo</label>
    <div class="col-sm-4">
        <img src="../assets/uploads/<?php echo $blog_photo; ?>" width="150">
    </div>
</div>

<!-- CHANGE IMAGE -->
<div class="form-group">
    <label class="col-sm-2 control-label">Change Photo</label>
    <div class="col-sm-4">
        <input type="file" name="blog_photo" onchange="previewImage(event)">
        <br><br>
        <img id="preview" width="120">
    </div>
</div>

<!-- BUTTON -->
<div class="form-group">
    <label class="col-sm-2 control-label"></label>
    <div class="col-sm-6">
        <button type="submit" name="form1" class="btn btn-success">
            <i class="fa fa-save"></i> Update Blog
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

<!-- CKEDITOR FIX -->


<!-- IMAGE PREVIEW -->
<script>
function previewImage(event){
    var reader = new FileReader();
    reader.onload = function(){
        document.getElementById('preview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>