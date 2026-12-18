<?php
include("connect.php"); // Include database connection

// Get place name from URL
$place = isset($_GET['place']) ? htmlspecialchars($_GET['place']) : '';

// Fetch the place ID based on the place name
$query_place = "SELECT id FROM places WHERE place_name LIKE '%$place%'";
$result_place = mysqli_query($conn, $query_place);

if (mysqli_num_rows($result_place) > 0) {
    $row_place = mysqli_fetch_assoc($result_place);
    $place_id = $row_place['id'];
    
    // Fetch tourist spots based on the place_id
    $query_tourist_spots = "SELECT * FROM tourist_spots WHERE place_id = $place_id";
    $result_tourist_spots = mysqli_query($conn, $query_tourist_spots);
} else {
    $result_tourist_spots = false;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Spots in <?php echo $place; ?></title>
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
            color: #333;
        }
        h1 {
            text-align: center;
            margin: 30px 0;
            font-size: 36px;
            color: #222;
            text-transform: capitalize;
        }
        .tourist-spot-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }
        .tourist-spot-item {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            padding: 20px;
            text-align: left;
            transition: transform 0.3s ease-in-out;
        }
        .tourist-spot-item:hover {
            transform: translateY(-10px);
        }
        .tourist-spot-item h2 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #007bff;
        }
        .tourist-spot-item p {
            margin-bottom: 10px;
            font-size: 16px;
        }
        .tourist-spot-item .rating {
            color: #ffcc00;
            font-weight: bold;
            font-size: 18px;
        }
        .no-tourist-spots {
            text-align: center;
            font-size: 20px;
            color: #ff0000;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <h1>Popular Tourist Spots in <?php echo $place; ?></h1>
    <div class="tourist-spot-list">
        <?php
        if ($result_tourist_spots && mysqli_num_rows($result_tourist_spots) > 0) {
            while ($row = mysqli_fetch_assoc($result_tourist_spots)) {
                echo '<div class="tourist-spot-item">';
                echo '<h2>' . htmlspecialchars($row['name']) . '</h2>';
                echo '<p><strong>Address:</strong> ' . htmlspecialchars($row['address']) . '</p>';
                echo '<p><strong>Contact agent:</strong> ' . htmlspecialchars($row['contact']) . '</p>';
                echo '<p class="rating"><strong>Rating:</strong> ' . htmlspecialchars($row['rating']) . '/5</p>';
                echo '</div>';
            }
        } else {
            echo '<p class="no-tourist-spots">No tourist spots found in ' . htmlspecialchars($place) . '.</p>';
        }
        ?>
    </div>
</body>
</html>
