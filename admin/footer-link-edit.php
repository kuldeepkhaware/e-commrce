<?php require_once('header.php'); ?>

<?php
$id = $_GET['id'];

// Fetch data
$statement = $pdo->prepare("SELECT * FROM tbl_footer_links WHERE id=?");
$statement->execute([$id]);
$row = $statement->fetch(PDO::FETCH_ASSOC);

// Update
if(isset($_POST['form1'])){
    $title = $_POST['title'];
    $url = $_POST['url'];
    $section = $_POST['section'];

    $statement = $pdo->prepare("UPDATE tbl_footer_links SET title=?, url=?, section=? WHERE id=?");
    $statement->execute([$title,$url,$section,$id]);

    echo "<script>alert('Updated Successfully');</script>";
}
?>
<section class="content-header">
	<div class="content-header-left">
		<h1>Edit Footer Link</h1>
	</div>
	<div class="content-header-right">
		<a href="footer-all.php" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>


<section class="content">
<div class="row">
<div class="col-md-12">

<div class="box box-info">

<div class="box-body">

<form method="post">

<div class="form-group">
<label>Title</label>
<input type="text" name="title" class="form-control" value="<?= $row['title'] ?>" required>
</div>

<div class="form-group">
<label>URL</label>
<input type="text" name="url" class="form-control" value="<?= $row['url'] ?>">
</div>

<div class="form-group">
<label>Section</label>
<select name="section" class="form-control">
<option value="information" <?= $row['section']=='information'?'selected':'' ?>>Information</option>
<option value="our_links" <?= $row['section']=='our_links'?'selected':'' ?>>Our Links</option>
<option value="extra" <?= $row['section']=='extra'?'selected':'' ?>>Extra</option>
</select>
</div>

<button type="submit" name="form1" class="btn btn-primary">Update</button>

<a href="footer-all.php" class="btn btn-default">Back</a>

</form>

</div>
</div>

</div>
</div>
</section>

<?php require_once('footer.php'); ?>