<?php
// Include the database connection file
include("connect.php");

// Check if the admin is logged in
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php'); // Redirect if not logged in
    exit();
}

// Check if the user ID is provided in the URL
if (isset($_GET['ID'])) {
    // Get the user ID from the URL and sanitize it
    $user_id = intval($_GET['ID']); // Ensure it's an integer to prevent SQL injection

    // Delete the user with the provided ID
    $query = "DELETE FROM user WHERE ID = $user_id"; // Ensure the column name is correct
    $result = mysqli_query($conn, $query);

    // Check if the query was successful
    if ($result) {
        // Redirect back to the admin dashboard after deletion
        header("Location: admin_dashboard.php");
        exit();
    } else {
        // Display an error if the query fails
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // If no ID is provided in the URL, show an error message
    echo "No user ID specified.";
}
?>
