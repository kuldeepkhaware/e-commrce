<?php require_once('header.php'); ?>

<?php
if(isset($_POST['form1'])) {
	$valid = 1;

    if(empty($_POST['tcat_name'])) {
        $valid = 0;
        $error_message .= "Top Category Name can not be empty<br>";
    } else {
    	// current category name
    	$statement = $pdo->prepare("SELECT * FROM tbl_top_category WHERE tcat_id=?");
		$statement->execute(array($_REQUEST['id']));
		$result = $statement->fetchAll(PDO::FETCH_ASSOC);
		foreach($result as $row) {
			$current_tcat_name = $row['tcat_name'];
		}

		$statement = $pdo->prepare("SELECT * FROM tbl_top_category WHERE tcat_name=? and tcat_name!=?");
    	$statement->execute(array($_POST['tcat_name'],$current_tcat_name));
    	$total = $statement->rowCount();							
    	if($total) {
    		$valid = 0;
        	$error_message .= 'Top Category name already exists<br>';
    	}
    }

    if($valid == 1) {

        // IMAGE UPLOAD
        if($_FILES['tcat_photo']['name'] != '') {

            $path = $_FILES['tcat_photo']['name'];
            $tmp_path = $_FILES['tcat_photo']['tmp_name'];

            $ext = pathinfo($path, PATHINFO_EXTENSION);
            $final_name = 'top-category-'.time().'.'.$ext;

            move_uploaded_file($tmp_path, '../assets/uploads/'.$final_name);

            $statement = $pdo->prepare("UPDATE tbl_top_category SET tcat_name=?, show_on_menu=?, tcat_photo=? WHERE tcat_id=?");
            $statement->execute(array($_POST['tcat_name'],$_POST['show_on_menu'],$final_name,$_REQUEST['id']));

        } else {

            $statement = $pdo->prepare("UPDATE tbl_top_category SET tcat_name=?, show_on_menu=? WHERE tcat_id=?");
            $statement->execute(array($_POST['tcat_name'],$_POST['show_on_menu'],$_REQUEST['id']));
        }

    	$success_message = 'Top Category is updated successfully.';
    }
}
?>

<?php
if(!isset($_REQUEST['id'])) {
	header('location: logout.php');
	exit;
} else {
	$statement = $pdo->prepare("SELECT * FROM tbl_top_category WHERE tcat_id=?");
	$statement->execute(array($_REQUEST['id']));
	$total = $statement->rowCount();
	$result = $statement->fetchAll(PDO::FETCH_ASSOC);
	if($total == 0) {
		header('location: logout.php');
		exit;
	}
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Edit Top Level Category</h1>
	</div>
	<div class="content-header-right">
		<a href="top-category.php" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>

<?php							
foreach ($result as $row) {
	$tcat_name = $row['tcat_name'];
    $show_on_menu = $row['show_on_menu'];
    $tcat_photo = $row['tcat_photo'];
}
?>

<section class="content">
<div class="row">
<div class="col-md-12">

<?php if($error_message): ?>
<div class="callout callout-danger">
<p><?php echo $error_message; ?></p>
</div>
<?php endif; ?>

<?php if($success_message): ?>
<div class="callout callout-success">
<p><?php echo $success_message; ?></p>
</div>
<?php endif; ?>

<form class="form-horizontal" action="" method="post" enctype="multipart/form-data">

<div class="box box-info">
<div class="box-body">

<!-- CATEGORY NAME -->
<div class="form-group">
<label class="col-sm-2 control-label">Top Category Name *</label>
<div class="col-sm-4">
<input type="text" class="form-control" name="tcat_name" value="<?php echo $tcat_name; ?>">
</div>
</div>

<!-- SHOW MENU -->
<div class="form-group">
<label class="col-sm-2 control-label">Show on Menu?</label>
<div class="col-sm-4">
<select name="show_on_menu" class="form-control">
<option value="0" <?php if($show_on_menu == 0) echo 'selected'; ?>>No</option>
<option value="1" <?php if($show_on_menu == 1) echo 'selected'; ?>>Yes</option>
</select>
</div>
</div>

<!-- EXISTING IMAGE -->
<div class="form-group">
<label class="col-sm-2 control-label">Existing Photo</label>
<div class="col-sm-4">
<?php if($tcat_photo != ''): ?>
<img src="../assets/uploads/<?php echo $tcat_photo; ?>" width="120">
<?php endif; ?>
</div>
</div>

<!-- UPLOAD IMAGE -->
<div class="form-group">
<label class="col-sm-2 control-label">Change Photo</label>
<div class="col-sm-4">
<input type="file" name="tcat_photo">
</div>
</div>

<!-- BUTTON -->
<div class="form-group">
<label class="col-sm-2 control-label"></label>
<div class="col-sm-6">
<button type="submit" class="btn btn-success" name="form1">Update</button>
</div>
</div>

</div>
</div>

</form>

</div>
</div>
</section>

<?php require_once('footer.php'); ?>