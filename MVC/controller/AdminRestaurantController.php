<?php

include "../config/db.php";

class AdminRestaurantController 
{

    // GET ALL RESTAURANTS
    public function getAllRestaurants() 
    {
        global $conn;

        $sql = "SELECT * FROM restaurants";
        return mysqli_query($conn, $sql);
    }

    // ADD RESTAURANT
    public function addRestaurant($name, $location, $area, $short_background, $goals) 
{
    global $conn;

    $sql = "INSERT INTO restaurants (name, location, area, short_background, goals)
            VALUES ('$name', '$location', '$area', '$short_background', '$goals')";

    return mysqli_query($conn, $sql);
}

    // DELETE RESTAURANT
    public function deleteRestaurant($id) 
    {
        global $conn;

        $sql = "DELETE FROM restaurants WHERE id=$id";
        return mysqli_query($conn, $sql);
    }


    public function updateRestaurant($id, $name, $location, $area, $short_background, $goals) 
    {
    global $conn;

    $sql = "UPDATE restaurants SET 
            name='$name',
            location='$location',
            area='$area',
            short_background='$short_background',
            goals='$goals'
            WHERE id=$id";

    return mysqli_query($conn, $sql);
    }

}


/* ================= HANDLE FORM SUBMIT (ADD) ================= */

if (isset($_POST['add_restaurant']))
{
                                                         
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $area = trim($_POST['area']);
    $short_background = trim($_POST['short_background']);
    $goals = trim($_POST['goals']);

    // VALIDATION
    if (empty($name) || empty($location) || empty($area))       //empty() = Checks if field is empty
    {

        die("Required fields cannot be empty.");                //die() = Stops execution if validation fails
        
    }

    $controller = new AdminRestaurantController();

    $controller->addRestaurant($name, $location, $area, $short_background, $goals);

    header("Location: ../view/restaurants.php");
    exit();

}


/* ================= HANDLE DELETE ================= */

if (isset($_GET['delete_id'])) 
{

    include "../config/db.php";

    $controller = new AdminRestaurantController();

    $controller->deleteRestaurant($_GET['delete_id']);

    header("Location: ../view/restaurants.php");
    exit();
}

/* ================= HANDLE UPDATE (EDIT) ================= */

if (isset($_POST['update_restaurant'])) {

    $controller = new AdminRestaurantController();

    $controller->updateRestaurant(
        $_POST['id'],
        $_POST['name'],
        $_POST['location'],
        $_POST['area'],
        $_POST['short_background'],
        $_POST['goals']
    );

    header("Location: ../view/restaurants.php");
    exit();
}


?>