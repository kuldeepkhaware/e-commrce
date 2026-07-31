<?php require_once('header.php'); ?>

<?php
// DELETE
if(isset($_GET['delete'])){
	$id = $_GET['delete'];
	$statement = $pdo->prepare("DELETE FROM testimonials WHERE id=?");
	$statement->execute([$id]);

	header("Location: testimonials.php");
	exit;
}

// STATUS TOGGLE
if(isset($_GET['status']) && isset($_GET['id'])){
	$id = $_GET['id'];
	$status = $_GET['status'];

	$statement = $pdo->prepare("UPDATE testimonials SET status=? WHERE id=?");
	$statement->execute([$status, $id]);

	header("Location: testimonials.php");
	exit;
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>View Testimonials</h1>
	</div>
	<div class="content-header-right">
		<a href="add-testimonial.php" class="btn btn-primary btn-sm">Add Testimonial</a>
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
								<th>Name</th>
								<th>Company</th>
								<th>Message</th>
								<th width="100">Status</th>
								<th width="120">Action</th>
							</tr>
						</thead>

						<tbody>
							<?php
							$i=0;
							$statement = $pdo->prepare("SELECT * FROM testimonials ORDER BY id DESC");
							$statement->execute();
							$result = $statement->fetchAll(PDO::FETCH_ASSOC);

							foreach ($result as $row) {
								$i++;
								?>
								<tr>
									<td><?php echo $i; ?></td>
									<td><?php echo $row['name']; ?></td>
									<td><?php echo $row['company']; ?></td>
									<td>
										<?php echo strlen($row['message']) > 60 
											? substr($row['message'],0,60).'...' 
											: $row['message']; ?>
									</td>

									<td>
										<?php if($row['status']==1): ?>
											<a href="?status=0&id=<?php echo $row['id']; ?>" class="btn btn-success btn-xs">Active</a>
										<?php else: ?>
											<a href="?status=1&id=<?php echo $row['id']; ?>" class="btn btn-default btn-xs">Inactive</a>
										<?php endif; ?>
									</td>

									<td>
										<a href="edit-testimonial.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-xs">Edit</a>
										<a href="#" class="btn btn-danger btn-xs" data-href="testimonial-delete.php?id=<?php echo $row['id']; ?>" data-toggle="modal" data-target="#confirm-delete">Delete</a>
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


<!-- DELETE MODAL -->
<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>

            <div class="modal-body">
                <p>Are you sure want to delete this testimonial?</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a class="btn btn-danger btn-ok">Delete</a>
            </div>

        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>