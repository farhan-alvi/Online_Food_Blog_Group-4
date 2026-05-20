<?php
include "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Food Blog - Control Panel</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .header {
            background: #333;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            width: 90%;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .card h2 {
            margin-top: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            margin: 5px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eee;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Online Food Blog Management System</h1>
    <p>Central Control Panel</p>
</div>

<div class="container">

    <div class="card">
        <h2>Quick Navigation</h2>

        <a class="btn" href="view/dashboard.php">Dashboard</a>
        <a class="btn" href="view/restaurants.php">Manage Restaurants</a>
        <a class="btn" href="view/add_restaurant.php">Add Restaurant</a>
    </div>

    <div class="card">
        <h2>Restaurant List</h2>

        <?php
        $sql = "SELECT * FROM restaurants ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0)
        {
        ?>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Location</th>
                <th>Area</th>
                <th>Actions</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['location']; ?></td>
                <td><?php echo $row['area']; ?></td>
                <td>
                    <a class="btn" href="view/restaurant_details.php?id=<?php echo $row['id']; ?>">
                        View
                    </a>

                    <a class="btn" href="view/edit_restaurant.php?id=<?php echo $row['id']; ?>">
                        Edit
                    </a>

                    <a class="btn" href="view/menu_items.php?restaurant_id=<?php echo $row['id']; ?>">
                        Manage Menu
                    </a>
                </td>
            </tr>

            <?php } ?>

        </table>

        <?php
        }
        else
        {
            echo "<p>No restaurants found.</p>";
        }
        ?>

    </div>

</div>

</body>
</html>

