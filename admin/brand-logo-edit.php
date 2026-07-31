<?php require_once('header.php'); ?>

<?php
if(!isset($_GET['id'])){
    header("Location: brand-logo.php");
    exit;
}

$id = $_GET['id'];

// Fetch data
$statement = $pdo->prepare("SELECT * FROM brand_logos WHERE id=?");
$statement->execute([$id]);
$row = $statement->fetch(PDO::FETCH_ASSOC);

if(!$row){
    header("Location: brand-logo.php");
    exit;
}

if(isset($_POST['update'])){

    $url = $_POST['url'];
    $photo = $_FILES['photo']['name'];
    $path = $_FILES['photo']['tmp_name'];

    // URL auto fix
    if($url && !preg_match("~^(?:f|ht)tps?://~i", $url)) {
        $url = "http://" . $url;
    }

    // If new image uploaded
    if($photo != ''){

        // delete old image
        if(file_exists('../assets/uploads/'.$row['photo'])){
            unlink('../assets/uploads/'.$row['photo']);
        }

        $final_name = time().'_'.$photo;
        move_uploaded_file($path, '../assets/uploads/'.$final_name);

        $statement = $pdo->prepare("UPDATE brand_logos SET photo=?, url=? WHERE id=?");
        $statement->execute([$final_name, $url, $id]);

    } else {

        $statement = $pdo->prepare("UPDATE brand_logos SET url=? WHERE id=?");
        $statement->execute([$url, $id]);
    }

    header("Location: brand-logo.php");
    exit;
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Edit Brand Logo</h1>
	</div>
	<div class="content-header-right">
		<a href="brand-logo.php" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>

<section class="content">
<div class="row">
<div class="col-md-12">

<div class="box box-info">
<div class="box-body">

<form method="post" enctype="multipart/form-data">

    <div class="form-group">
        <label>Current Logo</label><br>
        <img src="../assets/uploads/<?php echo $row['photo']; ?>" style="width:150px;">
    </div>

    <div class="form-group">
        <label>Change Logo (optional)</label>
        <input type="file" name="photo" class="form-control">
    </div>

    <div class="form-group">
        <label>Logo URL</label>
        <input type="text" name="url" class="form-control" 
               value="<?php echo $row['URL'] ?? $row['url']; ?>">
    </div>

    <button type="submit" name="update" class="btn btn-success">Update</button>

</form>

</div>
</div>

</div>
</div>
</section>

<?php require_once('footer.php'); ?>