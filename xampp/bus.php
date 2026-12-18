<?php
include("connect.php"); // Include database connection

// Get place name from URL
$place = isset($_GET['place']) ? htmlspecialchars($_GET['place']) : '';

// Get place_id from the places table
$query_place = "SELECT id FROM places WHERE place_name LIKE '%$place%'";
$result_place = mysqli_query($conn, $query_place);
$row_place = mysqli_fetch_assoc($result_place);
$place_id = $row_place['id'];

// Get bus type filter from the form (AC or Non-AC)
$bus_type = isset($_GET['bus_type']) ? htmlspecialchars($_GET['bus_type']) : '';

// Modify the query to filter by bus type if selected
$query = "SELECT * FROM bus WHERE place_id = '$place_id'";

if ($bus_type != '') {
    $query .= " AND type = '$bus_type'"; // Add condition based on selected bus type
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buses in <?php echo $place; ?></title>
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
        .filter-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .filter-container select {
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            margin-right: 10px;
        }
        .bus-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }
        .bus-item {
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
        .bus-item:hover {
            transform: translateY(-10px);
        }
        .bus-item .bus-info {
            flex: 1;
            padding-right: 10px;
        }
        .bus-item h2 {
            font-size: 22px;
            color: #007bff;
            margin-bottom: 10px;
        }
        .bus-item p {
            font-size: 16px;
            margin-bottom: 10px;
        }
        .bus-item p strong {
            font-weight: bold;
        }
        .no-buses {
            text-align: center;
            font-size: 20px;
            color: #ff0000;
            margin-top: 30px;
        }
        .reset-btn {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
        }
        .reset-btn:hover {
            background-color: #e53935;
        }
    </style>
</head>
<body>

    <h1>Available Buses in <?php echo $place; ?></h1>

    <!-- Filter Section -->
    <div class="filter-container">
        <form method="GET" action="">
            <input type="hidden" name="place" value="<?php echo $place; ?>">
            <select name="bus_type">
                <option value="">Select Bus Type</option>
                <option value="AC" <?php echo ($bus_type == 'AC') ? 'selected' : ''; ?>>AC</option>
                <option value="Non-AC" <?php echo ($bus_type == 'Non-AC') ? 'selected' : ''; ?>>Non-AC</option>
            </select>
            <button type="submit" style="padding: 10px 20px; font-size: 16px; cursor: pointer; background-color: #007bff; color: white; border: none; border-radius: 5px;">Filter</button>
        </form>

        <!-- Reset Filter Button -->
        <a href="?place=<?php echo $place; ?>" class="reset-btn">Reset Filter</a>
    </div>

    <div class="bus-list">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="bus-item">';
                echo '<div class="bus-info">';
                echo '<h2>' . htmlspecialchars($row['name']) . '</h2>';
                echo '<p><strong>Type:</strong> ' . htmlspecialchars($row['type']) . '</p>';
                echo '<p><strong>Contact:</strong> ' . htmlspecialchars($row['contact']) . '</p>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<p class="no-buses">No buses found in ' . htmlspecialchars($place) . '.</p>';
        }
        ?>
    </div>

</body>
</html>
