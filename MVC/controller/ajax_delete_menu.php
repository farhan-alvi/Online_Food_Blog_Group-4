<?php

include "../config/db.php";

header("Content-Type: application/json");

if(isset($_GET['id']))
{

    $id = $_GET['id'];

    $sql = "DELETE FROM menu_items WHERE id=$id";

    if(mysqli_query($conn, $sql))
    {

        echo json_encode([
            "message" => "Menu item deleted successfully"
        ]);

    }
    else
    {

        echo json_encode([
            "message" => "Delete failed"
        ]);

    }

}


else
{

    echo json_encode([
        "message" => "No ID received"
    ]);

}

?>