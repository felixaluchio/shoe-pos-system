<?php
session_start();

if(!isset($_SESSION['username'])){
  header("location:login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form action = "" method = "post">
    <label>Shoe Name: </label>
    <input type = "text" name = "shoe_name"><br>
    <label>Price: </label>
    <input type = "number" name="price"><br>
    <label>Stock Quantity: </label>
    <input type = "number" name = "stock_quantity"><br>
    <input type= "submit" value = "submit" name = "add_btn">
</form>
</body>
</html>
<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "tazzydb";


if(isset($_POST['add_btn'])){
$connect = mysqli_connect($server,$user,$password,$database);
if(!$connect){
  die("connection error: " .mysqli_connect_error());
}

  $shoe_name = htmlspecialchars($_POST['shoe_name'],ENT_QUOTES);
  $price = htmlspecialchars($_POST['price'],ENT_QUOTES);
  $quantity = htmlspecialchars($_POST['stock_quantity'],ENT_QUOTES);
  $upload = "INSERT INTO products(shoe_name,price,stock_quantity)VALUES('$shoe_name','$price','$quantity')";
   if(!empty($shoe_name)&&!empty($price)&&!empty($quantity)){
    $result = mysqli_query($connect,$upload);
    if($result){
      echo "Shoe added to the inventory";
    }else{
      echo "Unfortunately database not connected: ".mysqli_error($connect);
    }

   }else{
    echo "All fields must be filled!";
   }
   mysqli_close($connect);
}


?>