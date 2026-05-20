<?php

include "../config/session.php";

include "../config/db.php";

$restaurant_id = $_GET['restaurant_id'];

$sql = "SELECT * FROM restaurants WHERE id=$restaurant_id";
$result = mysqli_query($conn, $sql);

$restaurant = mysqli_fetch_assoc($result);

?>

<h2>Menu Management</h2>

<h3>
Restaurant: <?php echo $restaurant['name']; ?>
</h3>

<p>
Location: <?php echo $restaurant['location']; ?>
</p>

<hr>

<h3>Add Menu Item</h3>

<form action="../controller/MenuItemController.php" method="POST" enctype="multipart/form-data">          <!-- enctype="multipart/form-data" is REQUIRED for file upload.  Without it:  image upload never works.-->           

    <input type="hidden" 
           name="restaurant_id" 
           value="<?php echo $restaurant_id; ?>">

    <label>Food Name:</label><br>
    <input type="text" name="name"><br><br>

    <label>Description:</label><br>
    <textarea name="description"></textarea><br><br>

    <label>Price:</label><br>
    <input type="number" name="price"><br><br>

    <label>Food Image:</label><br>
    <input type="file" name="image"><br><br>

    <button type="submit" name="add_menu_item">
        Add Menu Item
    </button>

</form>



<hr>

<h3>All Menu Items</h3>

<?php

$sql2 = "SELECT * FROM menu_items 
         WHERE restaurant_id = $restaurant_id";       //means: only show foods belonging to THIS restaurant.

$result2 = mysqli_query($conn, $sql2);

while($item = mysqli_fetch_assoc($result2))
{

?>

    <div id="menu-item-<?php echo $item['id']; ?>" style="border:1px solid gray; padding:10px; margin:10px;">

        <h4>
            <?php echo $item['name']; ?>
        </h4>

        <img src="../public/uploads/menu/<?php echo $item['image_path']; ?>" width="150"> <br><br>

        <p>
            <?php echo $item['description']; ?>
        </p>

        <p>
            Price:  <?php echo $item['price']; ?> Taka
        </p>

        <a href="edit_menu_item.php?id=<?php echo $item['id']; ?>&restaurant_id=<?php echo $restaurant_id; ?>" style="margin-right:10px;">
         Edit
        </a>


        <button onclick="deleteMenuItem(<?php echo $item['id']; ?>)"> 
            Delete 
        </button>

    </div>



<?php

}

?>


<script src="../public/js/menu.js"></script>          <!--External js file link for delete menu item-->


