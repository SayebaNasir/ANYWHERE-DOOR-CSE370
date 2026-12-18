<?php
include("connect.php");

if (isset($_GET['place'])) {
    $place = mysqli_real_escape_string($conn, $_GET['place']);
    
    // Redirect to the services page with the place parameter
    header("Location: services.php?place=" . urlencode($place));
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>
</head>
<body>
    <p>Redirecting to services...</p>
</body>
</html>
