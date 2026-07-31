<?php require_once('header.php'); ?>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $company = $_POST['company'];
    $message = $_POST['message'];

    if($name == '' || $message == ''){
        $error = "Name and Message are required!";
    } else {

        $statement = $pdo->prepare("INSERT INTO testimonials(name, company, message) VALUES(?,?,?)");
        $statement->execute([$name, $company, $message]);

        header("Location: add-testimonial.php?success=1");
        exit;
    }
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Add Testimonial</h1>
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

					<!-- Success -->
					<?php if(isset($_GET['success'])): ?>
						<div class="alert alert-success">
							Testimonial Saved Successfully!
						</div>
					<?php endif; ?>

					<!-- Error -->
					<?php if(isset($error)): ?>
						<div class="alert alert-danger">
							<?php echo $error; ?>
						</div>
					<?php endif; ?>

					<form method="post">

						<div class="form-group">
							<label>Customer Name *</label>
							<input type="text" name="name" class="form-control" required>
						</div>

						<div class="form-group">
							<label>Company</label>
							<input type="text" name="company" class="form-control">
						</div>

						<div class="form-group">
							<label>Message *</label>
							<textarea name="message" class="form-control" rows="5" required></textarea>
						</div>

						<div class="form-group">
							<button type="submit" name="submit" class="btn btn-success">Save</button>
							<a href="testimonial-list.php" class="btn btn-default">Back</a>
						</div>

					</form>

				</div>
			</div>

		</div>
	</div>

</section>

<?php require_once('footer.php'); ?>