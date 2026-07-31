<?php require_once('header.php'); ?>

<?php
$id = $_GET['id'];

$statement = $pdo->prepare("SELECT * FROM testimonials WHERE id=?");
$statement->execute([$id]);
$row = $statement->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $company = $_POST['company'];
    $message = $_POST['message'];

    $statement = $pdo->prepare("UPDATE testimonials SET name=?, company=?, message=? WHERE id=?");
    $statement->execute([$name, $company, $message, $id]);

    header("Location: testimonial-list.php");
    exit;
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Edit Testimonial</h1>
	</div>
	<div class="content-header-right">
		<a href="testimonial-list.php" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>

<section class="content">

	<div class="row">
		<div class="col-md-12">

			<div class="box box-info">
				<div class="box-body">

					<form method="post">

						<div class="form-group">
							<label>Customer Name *</label>
							<input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
						</div>

						<div class="form-group">
							<label>Company</label>
							<input type="text" name="company" class="form-control" value="<?php echo $row['company']; ?>">
						</div>

						<div class="form-group">
							<label>Message *</label>
							<textarea name="message" class="form-control" rows="5" required><?php echo $row['message']; ?></textarea>
						</div>

						<button type="submit" class="btn btn-success" name="update">Update</button>

					</form>

				</div>
			</div>

		</div>
	</div>

</section>

<?php require_once('footer.php'); ?>