<?php

include "../config/session.php";

include "../config/db.php";

// TOTAL RESTAURANTS
$sql1 = "SELECT COUNT(*) AS total_restaurants FROM restaurants";        //COUNT(*) is used to count total rows from tables. 
$result1 = mysqli_query($conn, $sql1);
$data1 = mysqli_fetch_assoc($result1);

// TOTAL MENU ITEMS
$sql2 = "SELECT COUNT(*) AS total_menu_items FROM menu_items";
$result2 = mysqli_query($conn, $sql2);
$data2 = mysqli_fetch_assoc($result2);

// TOTAL REVIEWS
$sql3 = "SELECT COUNT(*) AS total_reviews FROM reviews";
$result3 = mysqli_query($conn, $sql3);
$data3 = mysqli_fetch_assoc($result3);

// TOTAL FOOD EXPERIENCE POSTS
$sql4 = "SELECT COUNT(*) AS total_posts FROM food_experience_posts";
$result4 = mysqli_query($conn, $sql4);
$data4 = mysqli_fetch_assoc($result4);

?>

<h2>Admin Dashboard</h2>

<div style="border:1px solid black; padding:15px; margin:10px;">
    <h3>Total Restaurants</h3>
    <p><?php echo $data1['total_restaurants']; ?></p>
</div>

<div style="border:1px solid black; padding:15px; margin:10px;">
    <h3>Total Menu Items</h3>
    <p><?php echo $data2['total_menu_items']; ?></p>
</div>

<div style="border:1px solid black; padding:15px; margin:10px;">
    <h3>Total Reviews</h3>
    <p><?php echo $data3['total_reviews']; ?></p>
</div>

<div style="border:1px solid black; padding:15px; margin:10px;">
    <h3>Total Food Experience Posts</h3>
    <p><?php echo $data4['total_posts']; ?></p>
</div>