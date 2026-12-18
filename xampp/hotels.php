<?php
include("connect.php"); // Include database connection

// Get place name and filter star rating from URL
$place = isset($_GET['place']) ? htmlspecialchars($_GET['place']) : '';
$filter_stars = isset($_GET['stars']) ? intval($_GET['stars']) : 0;

// Fetch the place ID based on the place name
$query_place = "SELECT id FROM places WHERE place_name LIKE '%$place%'";
$result_place = mysqli_query($conn, $query_place);

if (mysqli_num_rows($result_place) > 0) {
    $row_place = mysqli_fetch_assoc($result_place);
    $place_id = $row_place['id'];
    
    // Fetch hotels based on the place_id and filter
    $query_hotels = "SELECT * FROM hotels WHERE place_id = $place_id";
    if ($filter_stars > 0) {
        $query_hotels .= " AND stars = $filter_stars";
    }
    $result_hotels = mysqli_query($conn, $query_hotels);
} else {
    $result_hotels = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotels in <?php echo $place; ?></title>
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
        .hotel-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }
        .hotel-item {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            height: auto;
            padding: 20px;
            transition: transform 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        .hotel-item:hover {
            transform: translateY(-10px);
        }
        .hotel-item h2 {
            font-size: 22px;
            color: #007bff;
            margin-bottom: 10px;
        }
        .hotel-item p {
            font-size: 16px;
            margin-bottom: 10px;
        }
        .hotel-item p strong {
            font-weight: bold;
        }
        .hotel-item .rating {
            color: #ff9800;
            font-size: 18px;
            margin-bottom: 10px;
        }
        .hotel-item .stars {
            color: #ffcc00; /* Gold color for stars */
            font-size: 20px;
        }
        .no-hotels {
            text-align: center;
            font-size: 20px;
            color: #ff0000;
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <h1>Available Hotels in <?php echo $place; ?></h1>

    <!-- Filter Form -->
    <div class="filter-form">
        <form method="GET">
            <input type="hidden" name="place" value="<?php echo htmlspecialchars($place); ?>">
            <select name="stars">
                <option value="0">All Stars</option>
                <option value="3" <?php echo $filter_stars == 3 ? 'selected' : ''; ?>>3 Stars</option>
                <option value="4" <?php echo $filter_stars == 4 ? 'selected' : ''; ?>>4 Stars</option>
                <option value="5" <?php echo $filter_stars == 5 ? 'selected' : ''; ?>>5 Stars</option>
            </select>
            <button type="submit">Filter</button>
        </form>
    </div>

    <!-- Hotel List -->
    <div class="hotel-list">
        <?php
        if ($result_hotels && mysqli_num_rows($result_hotels) > 0) {
            while ($row = mysqli_fetch_assoc($result_hotels)) {
                echo '<div class="hotel-item">';
                echo '<h2>' . htmlspecialchars($row['name']) . '</h2>';
                echo '<p><strong>Address:</strong> ' . htmlspecialchars($row['address']) . '</p>';
                echo '<p><strong>Contact:</strong> ' . htmlspecialchars($row['contact']) . '</p>';
                echo '<p class="rating"><strong>Rating:</strong> ' . htmlspecialchars($row['rating']) . '/5</p>';
                
                // Display star rating
                $stars = str_repeat('★', intval($row['stars'])); // Repeat the star symbol
                echo '<p class="stars"><strong>Stars:</strong> ' . $stars . '</p>';
                
                echo '</div>';
            }
        } else {
            echo '<p class="no-hotels">No hotels found in ' . htmlspecialchars($place) . '.</p>';
        }
        ?>
    </div>

</body>
</html>
