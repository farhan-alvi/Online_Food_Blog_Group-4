<?php

include "../config/db.php";
include "../controller/AdminRestaurantController.php";

$id = $_GET['id'];

$sql = "SELECT * FROM restaurants WHERE id=$id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

?>

<h2>Edit Restaurant</h2>

<form action="../controller/AdminRestaurantController.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $data['name']; ?>"><br><br>

    <label>Location:</label><br>
    <input type="text" name="location" value="<?php echo $data['location']; ?>"><br><br>

    <label>Area:</label><br>
    <input type="text" name="area" value="<?php echo $data['area']; ?>"><br><br>

    <label>Short Background:</label><br>
    <textarea name="short_background"><?php echo $data['short_background']; ?></textarea><br><br>

    <label>Goals:</label><br>
    <textarea name="goals"><?php echo $data['goals']; ?></textarea><br><br>

    <button type="submit" name="update_restaurant">Update</button>

</form>