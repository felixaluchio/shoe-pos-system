<?php
session_start();

if(!isset($_SESSION['cart'])){
  $_SESSION['cart']=[];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>POS</title>
</head>
<body>
  <form action="" method="post">
    <label>Scan Shoe ID:</label>
    <input type = "number" name= "scanned_shoe">
    <input type = "submit" value="Add To Cart" name="add_to_cart_btn">
</form>
</body>
</html>
<?php
if(isset($_POST['add_to_cart_btn'])){

$server = "localhost";
$user = "root";
$password = "";
$database = "tazzydb";

$connect = mysqli_connect($server,$user,$password,$database);
 if(!$connect){
  die("database connection error: ".mysqli_connect_error());
 }

  $scanned_id = htmlspecialchars($_POST['scanned_shoe'],ENT_QUOTES);
  $sql = "SELECT*FROM products WHERE id = '$scanned_id'";

  $result = mysqli_query($connect,$sql);

  if(mysqli_num_rows($result)>0){
    $row = mysqli_fetch_assoc($result);

    $_SESSION['cart'][]= [
      "name" => $row['shoe_name'],
      "price"=> $row['price']
    ];
  }else{
    echo "Invalid Barcode/Shoe ID";
  }

  mysqli_close($connect);
}
echo "<h2>CURRENT SHOES</h2>";

$grand_total = 0;
 echo "<ul>";
  foreach($_SESSION['cart'] as $item){
     echo "<li> NAME: {$item['name']} | PRICE: {$item['price']}</li>";

     $grand_total = $grand_total + $item['price'];
  }
  echo "</ul>";
  $total=count($_SESSION['cart']);
  echo "Total number of shoes: ".$total."<br>";
  echo "Grand Total: $" . $grand_total;
  echo "<a href='clear_cart.php'>CLEAR CART</a>";
  echo "<a href='checkout.php'>CHECKOUT</a>";

  ?>

