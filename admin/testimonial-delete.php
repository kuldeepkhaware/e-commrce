<?php require_once('header.php'); ?>

<?php
if(!isset($_GET['id'])){
    header("Location: testimonials.php");
    exit;
}

$id = $_GET['id'];

// Check if exists
$statement = $pdo->prepare("SELECT * FROM testimonials WHERE id=?");
$statement->execute([$id]);
$total = $statement->rowCount();

if($total == 0){
    header("Location: testimonials.php");
    exit;
}

// Delete record
$statement = $pdo->prepare("DELETE FROM testimonials WHERE id=?");
$statement->execute([$id]);

header("Location: testimonials.php?msg=deleted");
exit;
?>