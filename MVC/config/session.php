<?php

session_start();

// TEMPORARY ADMIN SESSION

$_SESSION['role'] = 'admin';

if ($_SESSION['role'] != 'admin')
{
    header("Location: ../view/restaurants.php");
    exit();
}

?>