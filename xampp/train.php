<?php
include("connect.php"); // Include database connection

// Get place name from URL
$place = isset($_GET['place']) ? htmlspecialchars($_GET['place']) : '';

// Get place_id from the places table
$query_place = "SELECT id FROM places WHERE place_name LIKE '%$place%'";
$result_place = mysqli_query($conn, $query_place);
$row_place = mysqli_fetch_assoc($result_place);
$place_id = $row_place['id'];

// Fetch train options based on place_id
$query = "SELECT * FROM train WHERE place_id = '$place_id'";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Options in <?php echo $place; ?></title>
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            color: #333;
            line-height: 1.6;
        }
        h1 {
            text-align: center;
            margin: 50px 0;
            font-size: 36px;
            color: #333;
            text-transform: capitalize;
        }
        .train-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }
        .train-item {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            height: 200px;
            padding: 20px;
            transition: transform 0.3s ease-in-out;
            display: flex;
            flex-direction: row; /* Landscape layout */
            align-items: center;
            justify-content: space-between;
        }
        .train-item:hover {
            transform: translateY(-10px);
        }
        .train-item .train-info {
            flex: 1;
            padding-right: 10px;
        }
        .train-item h2 {
            font-size: 22px;
            color: #007bff;
            margin-bottom: 10px;
        }
        .train-item p {
            font-size: 16px;
            margin-bottom: 10px;
        }
        .train-item p strong {
            font-weight: bold;
        }
        .no-trains {
            text-align: center;
            font-size: 20px;
            color: #ff0000;
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <h1>Available Train Options in <?php echo $place; ?></h1>

    <div class="train-list">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="train-item">';
                echo '<div class="train-info">';
                echo '<h2>' . htmlspecialchars($row['name']) . '</h2>';
                echo '<p><strong>Contact:</strong> ' . htmlspecialchars($row['contact']) . '</p>';
                echo '<p><strong>Type:</strong> ' . htmlspecialchars($row['type']) . '</p>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<p class="no-trains">No train options found in ' . htmlspecialchars($place) . '.</p>';
        }
        ?>
    </div>

</body>
</html>
