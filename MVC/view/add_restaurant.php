<h2>Add Restaurant</h2>

<form method="POST" action="../controller/AdminRestaurantController.php" onsubmit="return validateRestaurantForm()" name="restaurantForm">

    <label>Restaurant Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Location:</label><br>
    <input type="text" name="location" required><br><br>

    <label>Area:</label><br>
    <input type="text" name="area" required><br><br>

    <label>Short Background:</label><br>
    <textarea name="short_background"></textarea><br><br>

    <label>Goals:</label><br>
    <textarea name="goals"></textarea><br><br>

    <button type="submit" name="add_restaurant">Add Restaurant</button>

</form>



<script src="../public/js/validation.js"></script>      <!--Link with external js file (validation.js file)-->