<?php
session_start();
include("connect.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
            background: url("img/bg.jpeg") no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }
        .container {
            text-align: center;
            padding: 10%;
            color: #fff;
        }
        .welcome {
            font-size: 60px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #fff;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
        }
        .question {
            font-size: 36px;
            font-weight: 600;
            color: #fff;
            margin-top: 20px;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-shadow: 2px 2px 10px rgb(251, 240, 240);
        }

        .user-icon-container {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 24px;
            color: #fff;
            cursor: pointer;
            background-color: #007bff;
            border-radius: 50%;
            padding: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .user-details {
            display: none;
            position: absolute;
            top: 60px;
            right: 0;
            background-color: #fff;
            color: #333;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0px 2px 15px rgba(0, 0, 0, 0.2);
            min-width: 200px;
            text-align: center;
        }

        .user-icon-container:hover .user-details,
        .user-details:hover {
            display: block;
        }

        .user-details p {
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .logout {
            display: inline-block;
            font-size: 16px;
            color: #fff;
            background-color: #dc3545;
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        .logout:hover {
            background-color: #b02a37;
        }

        .search-box {
            margin-top: 40px;
        }
        .search-input {
            width: 350px;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 30px;
            font-size: 18px;
            transition: border-color 0.3s;
        }
        .search-input:focus {
            border-color: #007bff;
        }
        .search-btn {
            padding: 12px 25px;
            font-size: 18px;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            margin-left: 10px;
            transition: background-color 0.3s ease;
        }
        .search-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <p class="welcome">
            Welcome to Anywhere Door<br>
            <?php 
            if(isset($_SESSION['email'])) {
                $email = $_SESSION['email'];
                $query = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
                while($row = mysqli_fetch_array($query)) {
                    echo $row['firstName'] . ' ' . $row['lastName'];
                }
            }
            ?>!
        </p>
        <p class="question">Where are you planning to visit?</p>
        <div class="search-box">
            <form method="GET" action="search.php">
              <input type="text" name="place" class="search-input" placeholder="Search for travel destinations..." required />
              <button type="submit" class="search-btn">Search</button>
            </form>
        </div>
    </div>

    <!-- User icon and details container -->
    <div class="user-icon-container">
        <i class="fas fa-user"></i> <!-- FontAwesome User Icon -->

        <div class="user-details">
            <p>
                <?php 
                if(isset($_SESSION['email'])) {
                    $email = $_SESSION['email'];
                    $query = mysqli_query($conn, "SELECT * FROM `user` WHERE email='$email'");
                    while($row = mysqli_fetch_array($query)) {
                        echo $row['firstName'] . ' ' . $row['lastName'];
                    }
                }
                ?>
            </p>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>

    <!-- Include Font Awesome for the user icon -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
