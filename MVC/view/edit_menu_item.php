<?php

include "../config/db.php";

$id = $_GET['id'];
$restaurant_id = $_GET['restaurant_id'];

$sql = "SELECT * FROM menu_items WHERE id=$id";

$result = mysqli_query($conn, $sql);

$item = mysqli_fetch_assoc($result);

?>

<h2>Edit Menu Item</h2>

<form action="../controller/MenuItemController.php" method="POST">

    <input type="hidden" name="id" 
           value="<?php echo $item['id']; ?>">

    <input type="hidden" name="restaurant_id" 
           value="<?php echo $restaurant_id; ?>">

    <label>Food Name:</label><br>
    <input type="text" name="name" 
           value="<?php echo $item['name']; ?>"><br><br>

    <label>Description:</label><br>
    <textarea name="description"><?php echo $item['description']; ?></textarea><br><br>

    <label>Price:</label><br>
    <input type="number" name="price" 
           value="<?php echo $item['price']; ?>"><br><br>

    <button type="submit" name="update_menu_item">
        Update Menu Item
    </button>

</form>