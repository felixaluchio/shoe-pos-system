<?php
session_start();
$_SESSION['cart']= [];
header("location:pos.php");
exit;
?>
