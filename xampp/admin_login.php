<?php
// Start the session
session_start();

// Include the database connection file
include("connect.php");

// Initialize variables to hold login errors and admin login success
$error = '';
$admin_logged_in = false;

if (isset($_POST['adminSignIn'])) {
    // Get the entered email and password
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to fetch admin credentials
    $query = "SELECT * FROM admins WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Admin login successful
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php"); // Redirect to admin dashboard
        exit();
    } else {
        // Admin login failed
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
            width: 400px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 8px;
            background-color: #f9f9f9;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <header style="text-align: center; padding: 1rem; background-color:rgb(125,125,235); border-bottom: 2px solid #ddd;">
        <h1 style="margin: 0; font-size: 2.5rem; font-family: 'Poppins', sans-serif; color:rgb(255, 255, 255);">Anywhere Door</h1>
        <p style="margin: 10; font-size: 1rem; color:rgb(255, 255, 255);">Travel Anywhere any Time!</p>
    </header>

    <div class="container">
        <h2>Admin Login</h2>
        
        <!-- Display error message if login failed -->
        <?php
        if ($error) {
            echo "<p class='error'>$error</p>";
        }
        ?>
        
        <form method="post" action="admin_login.php">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" id="email" placeholder="Admin Email" required>
                <label for="email">Email</label>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <label for="password">Password</label>
            </div>
            <input type="submit" class="btn" value="Sign In" name="adminSignIn">
        </form>
    </div>
</body>
</html>
