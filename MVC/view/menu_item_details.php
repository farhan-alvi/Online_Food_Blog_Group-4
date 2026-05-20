<?php

include "../config/db.php";

$id = $_GET['id'];

// GET MENU ITEM
$sql = "SELECT * FROM menu_items WHERE id=$id";
$result = mysqli_query($conn, $sql);

$item = mysqli_fetch_assoc($result);

// GET RESTAURANT
$restaurant_sql = "SELECT * FROM restaurants 
                   WHERE id=" . $item['restaurant_id'];

$restaurant_result = mysqli_query($conn, $restaurant_sql);

$restaurant = mysqli_fetch_assoc($restaurant_result);

?>

<h2><?php echo $item['name']; ?></h2>

<img src="../public/uploads/menu/<?php echo $item['image_path']; ?>"
     width="250">

<br><br>

<p>
Description: <?php echo $item['description']; ?>
</p>

<p>
Price:  <?php echo $item['price'];?> Taka
</p>

<hr>

<h3>Restaurant Information</h3>

<p>
Restaurant: <?php echo $restaurant['name']; ?>
</p>

<p>
Location: <?php echo $restaurant['location']; ?>
</p>

<p>
Area: <?php echo $restaurant['area']; ?>
</p>

<hr>

<h3>Reviews</h3>

<p>
Reviews will be added by Task 3 member.
</p>