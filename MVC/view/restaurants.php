<?php
include "../controller/AdminRestaurantController.php";

$controller = new AdminRestaurantController();
$result = $controller->getAllRestaurants();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restaurants</title>

    <!-- CSS LINK GOES HERE -->
    <link rel="stylesheet" href="../public/css/style.css">

</head>

<body>

<h2>Admin Restaurant List</h2>

<?php while($row = mysqli_fetch_assoc($result)) 
{ ?>

    <div style="border:1px solid gray; padding:10px; margin:10px;">

        <h3> <a href="restaurant_details.php?id=<?php echo $row['id']; ?>"> <?php echo $row['name']; ?> </a> </h3>      <!--MAKING RESTAURANT NAME CLICKABLE  When clicked:restaurant_details.php?id=1 ; Restaurant ID goes to details page.-->

        <p><b>Location:</b> <?php echo $row['location']; ?></p>

        <p><b>Area:</b> <?php echo $row['area']; ?></p>
    </div>


    <a href="../controller/AdminRestaurantController.php?delete_id=<?php echo $row['id']; ?>"
    onclick="return confirm('Are you sure you want to delete?')" style="margin-right:15px;">
    Delete                                  
    </a>

    <a href="edit_restaurant.php?id=<?php echo $row['id']; ?>" style="margin-right:15px;"> Edit </a> 

    <a href="menu_items.php?restaurant_id=<?php echo $row['id']; ?>"> Manage Menu </a> <br>


<?php } 
?>

</body>
</html>