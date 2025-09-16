<?php
// Database connection (adjust credentials as needed)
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>De La Salle University Thesis Management</title>
    <style>
        /* General Body Styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        /* Container Style */
        .container {
            padding: 40px;
            max-width: 1200px;
            margin: 50px auto;
            text-align: center;
        }

        /* Section Header Styles */
        h1 {
            color: #006747; /* De La Salle green */
            font-size: 3.5em;
            margin-bottom: 20px;
        }

        h2 {
            color: #004b38; /* Dark green */
            font-size: 2.5em;
            margin-top: 0;
            font-weight: bold;
        }

        /* Button Styles */
/* Button Styles */
.button-container {
    display: flex;
    flex-direction: column;  /* Change this from 'row' to 'column' */
    justify-content: center;
    align-items: center;  /* This centers the buttons vertically */
    gap: 20px;
    margin-top: 30px;
}

.dashboard-btn {
    padding: 20px 40px;
    font-size: 1.3em;
    text-decoration: none;
    background-color: #004b38;
    color: white;
    border-radius: 10px;
    transition: background-color 0.3s ease;
    width: 250px;  /* Optional: You can set a fixed width for the buttons */
}

.dashboard-btn:hover {
    background-color: #006747;
}

.dashboard-btn:active {
    background-color: #003a2a;
}

.button-container a {
    text-decoration: none;
}


        /* Footer Styling */
        footer {
            background-color: #004b38;
            color: white;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
        }
    </style>
</head>
<body>
<header>
    <nav style="background-color: #004b38; color: white; text-align: center; padding: 25px; width: 100%;">

    </nav>
</header>
    <!-- Main Content -->
    <div class="container">
        <h1>De La Salle University Thesis Management System</h1>
        <h2>Welcome to the Dashboard</h2>

        <p>Please select an option below to either view reports or download manuscripts:</p>

        <div class="button-container">
        <a href="nav.php" class="dashboard-btn">Home</a>

            <!-- View Report Button -->
            <a href="dbsearch.php" class="dashboard-btn">View Report</a>

            <!-- Download Manuscript Button -->
            <a href="reportsearch.php" class="dashboard-btn">Download Manuscript</a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>De La Salle University - Dasmariñas | Thesis Management System</p>
    </footer>

</body>
</html>
