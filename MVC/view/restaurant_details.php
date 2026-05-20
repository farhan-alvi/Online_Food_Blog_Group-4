<?php

include "../config/db.php";

$id = $_GET['id'];

// GET RESTAURANT
$sql = "SELECT * FROM restaurants WHERE id=$id";
$result = mysqli_query($conn, $sql);

$restaurant = mysqli_fetch_assoc($result);

// GET MENU ITEMS
$sql2 = "SELECT * FROM menu_items WHERE restaurant_id=$id";
$result2 = mysqli_query($conn, $sql2);

?>

<h2><?php echo $restaurant['name']; ?></h2>

<p>
Location: <?php echo $restaurant['location']; ?>
</p>

<p>
Area: <?php echo $restaurant['area']; ?>
</p>

<p>
Background: <?php echo $restaurant['short_background']; ?>
</p>

<p>
Goals: <?php echo $restaurant['goals']; ?>
</p>

<hr>

<h3>Menu Items</h3>

<?php while($item = mysqli_fetch_assoc($result2)) 
{ 
    ?>

    <div style="border:1px solid gray; padding:10px; margin:10px;">

        <h4> 
            <a href="menu_item_details.php?id=<?php echo $item['id']; ?>"> <?php echo $item['name']; ?> </a> 
        </h4>

        <img src="../public/uploads/menu/<?php echo $item['image_path']; ?>"
             width="150">

        <p><?php echo $item['description']; ?></p>

        <p>Price:  <?php echo $item['price']; ?> Taka </p>

    </div>

    <?php
} 

?>