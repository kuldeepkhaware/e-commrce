<?php require_once('header.php'); ?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$id = $_GET['id'];

// Fetch
$statement = $pdo->prepare("SELECT * FROM tbl_social2 WHERE id=?");
$statement->execute([$id]);
$row = $statement->fetch(PDO::FETCH_ASSOC);

if(!$row){
    die("No Data Found");
}

// Update
if(isset($_POST['form1'])){
    $icon = $_POST['icon'];
    $url  = $_POST['url'];

    $statement = $pdo->prepare("UPDATE tbl_social2 SET icon=?, url=? WHERE id=?");
    $statement->execute([$icon,$url,$id]);

    header("location: footer-all.php");
}
?>

<section class="content-header">
    <h1>Edit Social Media</h1>
</section>

<section class="content">
<div class="box box-info">
<div class="box-body">

<form method="post">

<div class="form-group">
<label>Icon</label>
<input type="text" name="icon" class="form-control" value="<?= $row['icon'] ?>" required>
<small>Example: fa-facebook</small>
</div>

<div class="form-group">
<label>URL</label>
<input type="text" name="url" class="form-control" value="<?= $row['url'] ?>">
</div>

<button type="submit" name="form1" class="btn btn-primary">Update</button>
<a href="footer-all.php" class="btn btn-default">Back</a>

</form>

</div>
</div>
</section>

<?php require_once('footer.php'); ?>