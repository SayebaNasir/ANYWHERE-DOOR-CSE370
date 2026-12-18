<?php
include("connect.php"); // Include database connection

// Get place name from URL
$place = isset($_GET['place']) ? htmlspecialchars($_GET['place']) : '';

// Get selected class filter
$selected_class = isset($_GET['class']) ? htmlspecialchars($_GET['class']) : '';

// Get place_id from the places table
$query_place = "SELECT id FROM places WHERE place_name LIKE '%$place%'";
$result_place = mysqli_query($conn, $query_place);
$row_place = mysqli_fetch_assoc($result_place);
$place_id = $row_place['id'];

// Build query with class filter
$query = "SELECT * FROM flight WHERE place_id = '$place_id'";
if (!empty($selected_class)) {
    $query .= " AND class = '$selected_class'";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Options in <?php echo $place; ?></title>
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
            margin-bottom: 20px;
        }
        .filter-form select {
            padding: 10px;
            font-size: 16px;
            margin-right: 10px;
        }
        .filter-form button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .filter-form button:hover {
            background-color: #0056b3;
        }
        .flight-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }
        .flight-item {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            padding: 20px;
            transition: transform 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
        }
        .flight-item:hover {
            transform: translateY(-10px);
        }
        .flight-item h2 {
            font-size: 22px;
            color: #007bff;
            margin-bottom: 10px;
        }
        .flight-item p {
            font-size: 16px;
            margin-bottom: 8px;
        }
        .flight-item p strong {
            font-weight: bold;
        }
        .no-flights {
            text-align: center;
            font-size: 20px;
            color: #ff0000;
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <h1>Available Flight Options in <?php echo $place; ?></h1>

    <!-- Filter Form -->
    <div class="filter-form">
        <form method="GET" action="">
            <input type="hidden" name="place" value="<?php echo $place; ?>">
            <select name="class">
                <option value="">All Classes</option>
                <option value="Economy" <?php if ($selected_class == 'Economy') echo 'selected'; ?>>Economy</option>
                <option value="Business" <?php if ($selected_class == 'Business') echo 'selected'; ?>>Business</option>
                <option value="First Class" <?php if ($selected_class == 'First Class') echo 'selected'; ?>>First Class</option>
            </select>
            <button type="submit">Filter</button>
        </form>
    </div>

    <div class="flight-list">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="flight-item">';
                echo '<h2>' . htmlspecialchars($row['airline_name']) . '</h2>';
                echo '<p><strong>Rating:</strong> ' . htmlspecialchars($row['rating']) . ' / 5</p>';
                echo '<p><strong>Class:</strong> ' . htmlspecialchars($row['class']) . '</p>';
                echo '<p><strong>Goes To:</strong> ' . htmlspecialchars($row['goes_to']) . '</p>';
                echo '</div>';
            }
        } else {
            echo '<p class="no-flights">No flight options found in ' . htmlspecialchars($place) . ' for the selected class.</p>';
        }
        ?>
    </div>

</body>
</html>
