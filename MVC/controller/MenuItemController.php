<?php

include "../config/db.php";

class MenuItemController
{

    // ADD MENU ITEM
    public function addMenuItem($restaurant_id, $name, $description, $price, $image_path)
    {
        global $conn;

        $sql = "INSERT INTO menu_items 
                (restaurant_id, name, description, price, image_path)
                VALUES
                ('$restaurant_id', '$name', '$description', '$price', '$image_path')";

        return mysqli_query($conn, $sql);
    }


    public function deleteMenuItem($id)
    {
        global $conn;

        $sql = "DELETE FROM menu_items WHERE id=$id";

        return mysqli_query($conn, $sql);
    }


    public function updateMenuItem($id, $name, $description, $price)
    {
        global $conn;

        $sql = "UPDATE menu_items SET
                name='$name',
                description='$description',
                price='$price'
                WHERE id=$id";

        return mysqli_query($conn, $sql);
    }


}


/* ============ HANDLE ADD MENU ITEM ============ */

if (isset($_POST['add_menu_item']))
{

    $price = $_POST['price'];

    // PRICE VALIDATION (ADDED FIX)
    if (!is_numeric($price) || $price <= 0)
    {
        die("Invalid price. Must be a positive number.");
    }


    $image_name = $_FILES['image']['name'];                     //Image validation only JPG/JPEG/PNG allowed
    $tmp_name = $_FILES['image']['tmp_name'];
    $image_size = $_FILES['image']['size'];

    $extension = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));

    $allowed = ["jpg", "jpeg", "png"];

    // CHECK FILE TYPE
    if (!in_array($extension, $allowed))
    {
        die("Only JPG, JPEG, PNG allowed.");
    }

    // CHECK FILE SIZE (2MB)
    if ($image_size > 2 * 1024 * 1024)              //1 MB = 1024 × 1024 bytes   THEN 2 MB MEANS: 2 × 1024 × 1024
    {
        die("Image size must be less than 2MB.");
    }

    $path = "../public/uploads/menu/" . $image_name;

    move_uploaded_file($tmp_name, $path);


    $controller = new MenuItemController();

    $controller->addMenuItem(
        $_POST['restaurant_id'],
        $_POST['name'],
        $_POST['description'],
        $price,
        $image_name
    );

    header("Location: ../view/menu_items.php?restaurant_id=" . $_POST['restaurant_id']);
    exit();
}


/* ============ HANDLE DELETE MENU ITEM ============ */

if (isset($_GET['delete_id']))
{

    $controller = new MenuItemController();

    $controller->deleteMenuItem($_GET['delete_id']);

    header("Location: ../view/menu_items.php?restaurant_id=" . $_GET['restaurant_id']);
    exit();
}


/* ============ HANDLE UPDATE MENU ITEM ============ */

if (isset($_POST['update_menu_item']))
{

    $controller = new MenuItemController();

    $controller->updateMenuItem(
        $_POST['id'],
        $_POST['name'],
        $_POST['description'],
        $_POST['price']
    );

    header("Location: ../view/menu_items.php?restaurant_id=" . $_POST['restaurant_id']);
    exit();
}

?>