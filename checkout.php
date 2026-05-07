<?php
session_start();

if(empty($_SESSION['cart'])){
  echo "Your cart is empty";
  exit;
}

$server = "localhost";
$user = "root";
$password = "";
$database = "tazzydb";

$connect = mysqli_connect($server,$user,$password,$database);

if(!$connect){
  die("connection failed: ".mysqli_connect_error());
}

foreach($_SESSION['cart'] as $item){
  $shoe_name=$item['name'];

  $sql = "UPDATE products SET stock_quantity = stock_quantity - 1 WHERE shoe_name = '$shoe_name' ";

  $result = mysqli_query($connect,$sql);
}

$_SESSION['cart'] = [];

mysqli_close($connect);

echo "Checkout Complete! Inventory has been updated.";
echo "<a href='pos.php'>BACK TO REGISTER</a>";

?>