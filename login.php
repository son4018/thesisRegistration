<?php
session_start();

// Database connection
$serverName = "LAPTOP-9RL09P47\SQLEXPRESS";
$connectionOptions = [
    "Database" => "Webapp1",
    "Uid" => "",
    "PWD" => ""
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn == false) {
    die(print_r(sqlsrv_errors(), true));
}

$error = '';

if (isset($_POST['login'])) {
    $loginId = $_POST['username']; // Get the LOGIN_ID from input
    $password = $_POST['password']; // Get the USER_PASSWORD from input

    // Query to validate user credentials
    $sql = "SELECT * FROM LOGIN WHERE LOGIN_ID = ? AND USER_PASSWORD = ?";
    $params = array($loginId, $password); // Use parameterized queries to prevent SQL injection
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Check if any row matches the credentials
    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['login_id'] = $row['LOGIN_ID']; // Store LOGIN_ID in session for further use
        header("Location: admindashboard.php"); // Redirect to admin dashboard
        exit;
    } else {
        $error = "Invalid LOGIN_ID or PASSWORD.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Login - De La Salle University</title>
    <style>
        /* General Body Styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* Header */
        header {
            background-color: #004b38;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-size: 1em;
            transition: color 0.3s ease, text-shadow 0.3s ease;
        }

        /* Hover Effect for Header Links */
        header a:hover {
            color: #006747; /* Light green */
            text-shadow: 0 0 5px #006747; /* Subtle glow effect */
            text-decoration: underline; /* Optional underline */
        }

        /* Login Container */
        .login-container {
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 400px;
            text-align: center;
            margin: auto;
        }

        .login-container h1 {
            color: #006747; /* De La Salle green */
            margin-bottom: 20px;
            font-size: 2em;
        }

        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
        }

        .login-container input[type="submit"] {
            background-color: #004b38; /* Dark green */
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
            width: 100%;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        /* Hover Effect for Login Button */
        .login-container input[type="submit"]:hover {
            background-color: #006747; /* Light green */
            transform: scale(1.05); /* Slight zoom-in effect */
        }

        .error {
            color: red;
            font-size: 0.9em;
            margin-bottom: 15px;
        }

        /* Footer */
        footer {
            background-color: #004b38;
            color: white;
            text-align: center;
            padding: 15px;
            position: relative;
            width: 100%;
            margin-top: auto;
        }
    </style>
</head>
<body>
<header>
    <div style="font-size: 1.5em; font-weight: bold;">De La Salle University - Admin Portal</div>
    <nav>
        <a href="nav.php">Home</a>
    </nav>
</header>

<div class="login-container">
    <h1>Admin Login</h1>
    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Login ID" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="login" value="Login">
    </form>
    <div class="footer">

    </div>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> De La Salle University - Dasmariñas. All rights reserved.</p>
</footer>
</body>
</html>
