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
    <title>Select Transport Type in <?php echo $place; ?></title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
            background: url('img/bg2.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            text-align: center;
            background: rgba(255, 255, 255, 0.9); /* Semi-transparent white background */
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        h1 {
            margin-bottom: 20px;
            font-size: 2rem;
            color: #007bff;
        }
        .options {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin-top: 30px;
        }
        .option {
            width: 45%;
            margin: 10px 0;
            padding: 20px;
            background: rgba(255, 255, 255, 0.7); /* Semi-transparent background */
            border: 1px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .option:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .option h2 {
            margin: 0;
            font-size: 1.5rem;
            color: #007bff;
        }
        .option p {
            margin: 10px 0 0;
            font-size: 1rem;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>What Type of Transport Are You Looking For in <?php echo $place; ?>?</h1>
        <div class="options">
            <div class="option" onclick="location.href='bus.php?place=<?php echo urlencode($place); ?>';">
                <h2>Bus</h2>
                <p>Find available buses for your trip to <?php echo $place; ?>.</p>
            </div>
            <div class="option" onclick="location.href='train.php?place=<?php echo urlencode($place); ?>';">
                <h2>Train</h2>
                <p>Find available trains for your journey to <?php echo $place; ?>.</p>
            </div>
            <div class="option" onclick="location.href='flight.php?place=<?php echo urlencode($place); ?>';">
                <h2>Flight</h2>
                <p>Find available flights to <?php echo $place; ?>.</p>
            </div>
        </div>
    </div>
</body>
</html>
