<?php
include("connect.php"); // Include database connection

// Get place name and cuisine from URL
$place = isset($_GET['place']) ? htmlspecialchars($_GET['place']) : '';
$filter_cuisine = isset($_GET['cuisine']) ? htmlspecialchars($_GET['cuisine']) : '';

// Fetch the place ID based on the place name
$query_place = "SELECT id FROM places WHERE place_name LIKE '%$place%'";
$result_place = mysqli_query($conn, $query_place);

if (mysqli_num_rows($result_place) > 0) {
    $row_place = mysqli_fetch_assoc($result_place);
    $place_id = $row_place['id'];
    
    // Fetch restaurants based on the place_id and filter
    $query_restaurants = "SELECT * FROM restaurants WHERE place_id = $place_id";
    if (!empty($filter_cuisine)) {
        $query_restaurants .= " AND cuisine = '$filter_cuisine'";
    }
    $result_restaurants = mysqli_query($conn, $query_restaurants);
} else {
    $result_restaurants = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurants in <?php echo $place; ?></title>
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
        .filter-form {
            text-align: center;
            margin-bottom: 30px;
        }
        .filter-form select {
            padding: 10px;
            font-size: 16px;
        }
        .filter-form button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .filter-form button:hover {
            background-color: #0056b3;
        }
        .restaurant-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }
        .restaurant-item {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            height: 280px;
            padding: 20px;
            transition: transform 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: space-between;
        }
        .restaurant-item:hover {
            transform: translateY(-10px);
        }
        .restaurant-item h2 {
            font-size: 22px;
            color: #007bff;
            margin-bottom: 10px;
        }
        .restaurant-item p {
            font-size: 16px;
            margin-bottom: 10px;
        }
        .restaurant-item p strong {
            font-weight: bold;
        }
        .no-restaurants {
            text-align: center;
            font-size: 20px;
            color: #ff0000;
            margin-top: 30px;
        }
        .restaurant-item .rating {
            font-size: 18px;
            color: #ffcc00;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>Best Restaurants in <?php echo $place; ?></h1>

    <!-- Filter Form -->
    <div class="filter-form">
        <form method="GET">
            <input type="hidden" name="place" value="<?php echo htmlspecialchars($place); ?>">
            <select name="cuisine">
                <option value="">All Cuisines</option>
                <option value="Bangla" <?php echo $filter_cuisine === 'Bangla' ? 'selected' : ''; ?>>Bangla</option>
                <option value="Thai" <?php echo $filter_cuisine === 'Thai' ? 'selected' : ''; ?>>Thai</option>
                <option value="Chinese" <?php echo $filter_cuisine === 'Chinese' ? 'selected' : ''; ?>>Chinese</option>
            </select>
            <button type="submit">Filter</button>
        </form>
    </div>

    <!-- Restaurant List -->
    <div class="restaurant-list">
        <?php
        if ($result_restaurants && mysqli_num_rows($result_restaurants) > 0) {
            while ($row = mysqli_fetch_assoc($result_restaurants)) {
                echo '<div class="restaurant-item">';
                echo '<h2>' . htmlspecialchars($row['name']) . '</h2>';
                echo '<p><strong>Address:</strong> ' . htmlspecialchars($row['address']) . '</p>';
                echo '<p><strong>Contact:</strong> ' . htmlspecialchars($row['contact']) . '</p>';
                echo '<p><strong>Cuisine:</strong> ' . htmlspecialchars($row['cuisine']) . '</p>';
                echo '<p class="rating"><strong>Rating:</strong> ' . htmlspecialchars($row['rating']) . '/5</p>';
                echo '</div>';
            }
        } else {
            echo '<p class="no-restaurants">No restaurants found in ' . htmlspecialchars($place) . '.</p>';
        }
        ?>
    </div>

</body>
</html>
