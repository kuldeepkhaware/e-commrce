<?php require_once('header.php'); ?>

<?php
// DELETE
if(isset($_GET['delete'])){
	$id = $_GET['delete'];

	$statement = $pdo->prepare("SELECT * FROM brand_logos WHERE id=?");
	$statement->execute([$id]);
	$row = $statement->fetch(PDO::FETCH_ASSOC);

	if($row){
		unlink('../assets/uploads/'.$row['photo']);
	}

	$statement = $pdo->prepare("DELETE FROM brand_logos WHERE id=?");
	$statement->execute([$id]);

	header("Location: brand-logo.php");
	exit;
}

// STATUS
if(isset($_GET['status']) && isset($_GET['id'])){
	$statement = $pdo->prepare("UPDATE brand_logos SET status=? WHERE id=?");
	$statement->execute([$_GET['status'], $_GET['id']]);

	header("Location: brand-logo.php");
	exit;
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>View Brand Logos</h1>
	</div>
	<div class="content-header-right">
		<a href="brand-logo-add.php" class="btn btn-primary btn-sm">Add Logo</a>
	</div>
</section>

<section class="content">

	<div class="row">
		<div class="col-md-12">

			<div class="box box-info">
				<div class="box-body table-responsive">

					<table id="example1" class="table table-bordered table-hover table-striped">
						<thead>
							<tr>
								<th width="30">#</th>
								<th>Logo</th>
								<th>URL</th> <!-- ✅ Added -->
								<th width="100">Status</th>
								<th width="120">Action</th>
							</tr>
						</thead>

						<tbody>
							<?php
							$i=0;
							$statement = $pdo->prepare("SELECT * FROM brand_logos ORDER BY id DESC");
							$statement->execute();
							$result = $statement->fetchAll(PDO::FETCH_ASSOC);

							foreach ($result as $row) {
								$i++;
								?>
								<tr>
									<td><?php echo $i; ?></td>

									<td>
										<img src="../assets/uploads/<?php echo $row['photo']; ?>" style="width:120px;">
									</td>
                                        
                                        <td>
                                            <?php if(!empty($row['URL'])): ?>
                                                <a href="<?php echo $row['URL']; ?>" target="_blank">
                                                    <?php echo $row['URL']; ?>
                                                </a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
									<td>
										<?php if($row['status']==1): ?>
											<a href="?status=0&id=<?php echo $row['id']; ?>" class="btn btn-success btn-xs">Active</a>
										<?php else: ?>
											<a href="?status=1&id=<?php echo $row['id']; ?>" class="btn btn-default btn-xs">Inactive</a>
										<?php endif; ?>
									</td>

									<td> 
									     <a href="brand-logo-edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-xs">Edit</a>
										<a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-xs">Delete</a>
									</td>
								</tr>
								<?php
							}
							?>							
						</tbody>

					</table>

				</div>
			</div>

		</div>
	</div>

</section>

<?php require_once('footer.php'); ?>