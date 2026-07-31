<?php require_once('header.php'); ?>

<?php
// ================= ADD LINK =================
if(isset($_POST['add_link'])){
    $statement = $pdo->prepare("INSERT INTO tbl_footer_links (title,url,section,status) VALUES (?,?,?,1)");
    $statement->execute([$_POST['title'],$_POST['url'],$_POST['section']]);
}

// ================= DELETE LINK =================
if(isset($_GET['delete'])){
    $statement = $pdo->prepare("DELETE FROM tbl_footer_links WHERE id=?");
    $statement->execute([$_GET['delete']]);
    header("location: footer-all.php");
}

// ================= SOCIAL ADD =================
if(isset($_POST['add_social'])){
    $statement = $pdo->prepare("INSERT INTO tbl_social2 (icon,url,status) VALUES (?,?,1)");
    $statement->execute([$_POST['icon'],$_POST['url']]);
}

// ================= SOCIAL DELETE =================
if(isset($_GET['delete_social'])){
    $statement = $pdo->prepare("DELETE FROM tbl_social2 WHERE id=?");
    $statement->execute([$_GET['delete_social']]);
    header("location: footer-all.php");
}

// ================= LOGO UPLOAD =================
if(isset($_POST['update_logo'])){
    if($_FILES['logo']['name'] != ''){
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $file_name = 'logo_'.time().'.'.$ext;

        move_uploaded_file($_FILES['logo']['tmp_name'], '../img/'.$file_name);

        // delete old
        $old = $pdo->query("SELECT * FROM tbl_footer_settings WHERE id=1")->fetch();
        if($old['logo'] != ''){
            @unlink('../img/'.$old['logo']);
        }

        $statement = $pdo->prepare("UPDATE tbl_footer_settings SET logo=? WHERE id=1");
        $statement->execute([$file_name]);

        header("location: footer-all.php");
    }
}

// ================= UPDATE ABOUT =================
if(isset($_POST['update_about'])){
    $statement = $pdo->prepare("UPDATE tbl_footer_about SET content=? WHERE id=1");
    $statement->execute([$_POST['content']]);
}

// ================= UPDATE CONTACT =================
if(isset($_POST['update_contact'])){
    $statement = $pdo->prepare("UPDATE tbl_footer_contact SET address=?, email=?, phone=? WHERE id=1");
    $statement->execute([$_POST['address'],$_POST['email'],$_POST['phone']]);
}
?>

<section class="content-header">
    <h1>Footer Management</h1>
</section>

<section class="content">
<div class="box box-info">

<!-- ADD LINK -->
<div class="box-header"><h3>Add Footer Link</h3></div>
<div class="box-body">
<form method="post" class="form-inline">
<input type="text" name="title" class="form-control" placeholder="Title" required>
<input type="text" name="url" class="form-control" placeholder="URL">
<select name="section" class="form-control">
<option value="information">Information</option>
<option value="our_links">Our Links</option>
<option value="extra">Extra</option>
</select>
<button type="submit" name="add_link" class="btn btn-success">Add</button>
</form>
</div>

<hr>

<!-- ALL LINKS -->
<div class="box-header"><h3>All Footer Links</h3></div>
<div class="box-body">
<table class="table table-bordered">
<tr>
<th>#</th>
<th>Title</th>
<th>URL</th>
<th>Section</th>
<th>Action</th>
</tr>

<?php
$i=0;
$data = $pdo->query("SELECT * FROM tbl_footer_links ORDER BY id DESC")->fetchAll();
foreach($data as $row){
$i++;
?>
<tr>
<td><?= $i ?></td>
<td><?= $row['title'] ?></td>
<td><?= $row['url'] ?></td>
<td><?= $row['section'] ?></td>
<td>
<a href="footer-link-edit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-xs">Edit</a>
<a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-xs">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<hr>

<!-- SOCIAL -->
<div class="box-header"><h3>Social Media</h3></div>
<div class="box-body">

<form method="post" class="form-inline">
<input type="text" name="icon" class="form-control" placeholder="fa-facebook" required>
<input type="text" name="url" class="form-control" placeholder="https://...">
<button type="submit" name="add_social" class="btn btn-success">Add</button>
</form>

<br>

<table class="table table-bordered">
<tr>
<th>#</th>
<th>Icon</th>
<th>URL</th>
<th>Action</th>
</tr>

<?php
$i=0;
$social = $pdo->query("SELECT * FROM tbl_social2")->fetchAll();
foreach($social as $row){
$i++;
?>
<tr>
<td><?= $i ?></td>
<td><i class="fa <?= $row['icon'] ?>"></i> <?= $row['icon'] ?></td>
<td><?= $row['url'] ?></td>
<td>
<a href="footer-social-edit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-xs">Edit</a>
<a href="?delete_social=<?= $row['id'] ?>" class="btn btn-danger btn-xs">Delete</a>
</td>
</tr>
<?php } ?>
</table>

</div>

<hr>

<!-- LOGO -->
<div class="box-header"><h3>Footer Logo</h3></div>
<div class="box-body">

<?php $setting = $pdo->query("SELECT * FROM tbl_footer_settings WHERE id=1")->fetch(); ?>

<img src="../img/<?= $setting['logo']; ?>" style="width:150px;"><br><br>

<form method="post" enctype="multipart/form-data">
<input type="file" name="logo" class="form-control" required><br>
<button type="submit" name="update_logo" class="btn btn-primary">Update Logo</button>
</form>

</div>

<hr>

<!-- ABOUT -->
<div class="box-header"><h3>About Section</h3></div>
<div class="box-body">

<?php $about = $pdo->query("SELECT * FROM tbl_footer_about WHERE id=1")->fetch(); ?>

<form method="post">
<textarea name="content" class="form-control"><?= $about['content'] ?></textarea><br>
<button type="submit" name="update_about" class="btn btn-primary">Update</button>
</form>

</div>

<hr>

<!-- CONTACT -->
<div class="box-header"><h3>Contact Section</h3></div>
<div class="box-body">

<?php $contact = $pdo->query("SELECT * FROM tbl_footer_contact WHERE id=1")->fetch(); ?>

<form method="post">
<input type="text" name="address" class="form-control" value="<?= $contact['address'] ?>"><br>
<input type="text" name="email" class="form-control" value="<?= $contact['email'] ?>"><br>
<input type="text" name="phone" class="form-control" value="<?= $contact['phone'] ?>"><br>

<button type="submit" name="update_contact" class="btn btn-primary">Update</button>
</form>

</div>

</div>
</section>

<?php require_once('footer.php'); ?>