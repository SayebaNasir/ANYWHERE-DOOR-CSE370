<?php
// Include the database connection file
include("connect.php");

// Check if the admin is logged in
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php'); // Redirect if not logged in
    exit();
}

// Fetch all users from the 'user' table
$query = "SELECT * FROM user"; // Correct table name
$result = mysqli_query($conn, $query);

// Check for query errors
if (!$result) {
    die("Query Failed: " . mysqli_error($conn)); // Print the error message if the query fails
}

// Log out action
if (isset($_POST['logout'])) {
    session_start();
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session
    header('Location: index.php'); // Redirect to index page after logout
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Reset some default styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7fc;
            color: #333;
            line-height: 1.6;
        }

        header {
            background-color: #4CAF50;
            padding: 20px;
            text-align: center;
            color: white;
        }

        header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        header p {
            font-size: 1.2rem;
        }

        .container {
            width: 80%;
            margin: 30px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #4CAF50;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        td a {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        td a:hover {
            text-decoration: underline;
        }

        .btn {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-align: center;
            margin-top: 20px;
            display: inline-block;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        @media (max-width: 768px) {
            table, th, td {
                font-size: 14px;
            }

            .container {
                width: 90%;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Anywhere Door Admin Panel</h1>
        <p>Welcome to the Admin Dashboard</p>
    </header>

    <div class="container">
        <h2>Users List</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            <?php
            // Fetch and display all users
            while ($user = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$user['ID']}</td>
                        <td>{$user['firstName']}</td>
                        <td>{$user['lastName']}</td>
                        <td>{$user['email']}</td>
                        <td><a href='delete_user.php?ID={$user['ID']}'>Delete</a></td>
                    </tr>";
            }
            ?>
        </table>

        <!-- Log out button -->
        <form method="post">
            <button type="submit" name="logout" class="logout-btn">Log Out</button>
        </form>
    </div>

</body>
</html>
