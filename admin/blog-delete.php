<?php
require_once('header.php');

$id = $_GET['id'];

$statement = $pdo->prepare("DELETE FROM tbl_blog WHERE blog_id=?");
$statement->execute([$id]);

header("location: blog.php");
?>