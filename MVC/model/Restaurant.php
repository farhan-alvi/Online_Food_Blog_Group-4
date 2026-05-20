<?php

include "../config/db.php";

class Restaurant {

    // GET ALL RESTAURANTS
    public function getAllRestaurants() {
        global $conn;

        $sql = "SELECT * FROM restaurants";
        return mysqli_query($conn, $sql);
    }

}

?>