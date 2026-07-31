<?php require_once('header.php'); ?>

<section class="content-header">
    <div class="content-header-left">
        <h1>View Blogs</h1>
    </div>
    <div class="content-header-right">
        <a href="blog-add.php" class="btn btn-primary btn-sm">Add Blog</a>
    </div>
</section>

<section class="content">

<div class="row">
<div class="col-md-12">

<div class="box box-info">
<div class="box-body table-responsive">

<table id="example1" class="table table-bordered table-striped">

<thead>
<tr>
<th width="50">#</th>
<th width="120">Photo</th>
<th>Title</th>
<th width="120">Date</th>
<th width="150">Action</th>
</tr>
</thead>

<tbody>

<?php
$i=0;
$statement = $pdo->prepare("SELECT * FROM tbl_blog ORDER BY blog_id DESC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row){
$i++;
?>

<tr>
<td><?php echo $i; ?></td>

<td>
<img src="../assets/uploads/<?php echo $row['blog_photo']; ?>" 
style="width:80px;height:60px;object-fit:cover;">
</td>

<td><?php echo $row['blog_title']; ?></td>

<td><?php echo date('d M Y', strtotime($row['blog_date'])); ?></td>

<td>

<a href="blog-edit.php?id=<?php echo $row['blog_id']; ?>" 
class="btn btn-primary btn-xs">Edit</a>

<a href="blog-delete.php?id=<?php echo $row['blog_id']; ?>" 
class="btn btn-danger btn-xs"
onclick="return confirm('Are you sure?');">Delete</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

</div>
</div>

</section>

<?php require_once('footer.php'); ?>