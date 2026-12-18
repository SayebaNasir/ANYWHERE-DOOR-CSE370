<?php
include("connect.php"); // Include database connection

// Get place name from URL
$place = isset($_GET['place']) ? htmlspecialchars($_GET['place']) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transport in <?php echo $place; ?></title>
    <style>
        /* Add your styling here */
    </style>
</head>
<body>
    <h1>Select Transport Type in <?php echo $place; ?></h1>
    <div class="transport-options">
        <a href="select_transport_type.php?place=<?php echo urlencode($place); ?>&type=bus">Bus</a>
        <a href="select_transport_type.php?place=<?php echo urlencode($place); ?>&type=train">Train</a>
        <a href="select_transport_type.php?place=<?php echo urlencode($place); ?>&type=flight">Flight</a>
    </div>
</body>
</html>
