<?php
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

$searchKeyword = ''; 
$searchResults = []; // To hold search results

// Search logic if the form is submitted
if (isset($_POST['search'])) {
    $searchKeyword = $_POST['title_id']; // Get the submitted search keyword
    $sql = "
        WITH RankedResults AS (
            SELECT 
                t.TITLE_ID, 
                t.TITLE_NAME, 
                t.PROGRAM, 
                a.LAST_NAME AS AUTHOR_LAST_NAME, 
                a.FIRST_NAME AS AUTHOR_FIRST_NAME,
                adv.LAST_NAME AS ADVISER_LAST_NAME, 
                adv.FIRST_NAME AS ADVISER_FIRST_NAME,
                ROW_NUMBER() OVER (PARTITION BY t.TITLE_ID ORDER BY t.TITLE_ID) AS RowNum
            FROM TITLE t 
            JOIN AUTHOR a ON t.TITLE_ID = a.TITLE_ID 
            LEFT JOIN ADVISER adv ON t.TITLE_ID = adv.TITLE_ID
            WHERE t.TITLE_ID LIKE ? 
               OR t.TITLE_NAME LIKE ? 
               OR t.PROGRAM LIKE ? 
               OR a.LAST_NAME LIKE ? 
               OR a.FIRST_NAME LIKE ? 
               OR adv.LAST_NAME LIKE ? 
               OR adv.FIRST_NAME LIKE ?
        )
        SELECT * FROM RankedResults WHERE RowNum = 1"; // Select only the first record per TITLE_ID
    
    $searchParam = '%' . $searchKeyword . '%'; // Add wildcards for partial match
    $params = array_fill(0, 7, $searchParam); // Prepare parameters for each LIKE condition
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Fetch the data
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $searchResults[] = $row;
    }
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
        /* Login button hover effect */
        .login-container input[type="submit"]:hover {
        background-color: #003a2a; /* Darker green on hover */
        cursor: pointer;
    }

    /* Navbar link hover effect */
    header nav a:hover {
        background-color: #006747; /* Darker green background */
        color: white;
    }
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f4f9;
        margin: 0;
        padding: 0;
        text-align: center;
    }

    /* Navbar Styles */
    nav {
        background-color: #004b38; /* De La Salle green */
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 20px;
    }

    nav ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        display: flex;
    }

    nav ul li {
        margin-right: 20px;
    }

    nav ul li a {
        display: block;
        color: white;
        padding: 14px 20px;
        text-align: center;
        text-decoration: none;
    }

    nav ul li a:hover {
        background-color: #006747; /* Darker shade of De La Salle green */
    }

    /* Search Bar Styles */
    .search-bar {
        display: flex;
        align-items: center;
    }

    .search-bar input[type="text"] {
        padding: 10px;
        font-size: 1em;
        border: 2px solid #ddd;
        border-radius: 5px;
        width: 200px;
    }

    .search-bar input[type="submit"] {
        background-color: #004b38;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1em;
        margin-left: 10px;
    }

    .search-bar input[type="submit"]:hover {
        background-color: #003a2a;
    }

    /* Container Style */
    .container {
        padding: 20px;
        max-width: 1200px;
        margin: 30px auto;
    }

    /* Section Header Styles */
    h1 {
        color: #006747; /* De La Salle green */
        font-size: 3em;
        margin-bottom: 20px;
    }

    h2 {
        color: #004b38; /* Dark green */
        font-size: 2em;
        margin-top: 0;
    }

    /* Table Styles */
    table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
        background-color: #ffffff;
    }

    table, th, td {
        border: 1px solid #ddd;
    }

    th, td {
        padding: 15px;
        text-align: left;
        font-size: 1.1em;
    }

    th {
        background-color: #f4f4f9;
        color: #006747;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    td {
        font-size: 1em;
        color: #333;
    }

    /* Footer Style */
    footer {
        background-color: #004b38; /* De La Salle green */
        color: white;
        padding: 5px 0;
        position: fixed;
        bottom: 0;
        width: 100%;
        text-align: center;
    }

    .footer p {
        margin: 0;
    }
    .view-chapter-btn {
    background-color: #006747; /* De La Salle green */
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1em;
    transition: background-color 0.3s ease;
}

.view-chapter-btn:hover {
    background-color: #004b38; /* Darker green on hover */
}

</style>

</head>
<body>

    <!-- Navigation Bar -->
    <nav>
        <ul>
            <li><a href="thesis.php">Thesis Registration</a></li>
            <li><a href="login.php">Admin Login</a></li>
        </ul>
        <div class="search-bar">
            <form method="POST">
                <input type="text" name="title_id" placeholder="Search Title or Keyword" value="<?php echo htmlspecialchars($searchKeyword); ?>" required>
                <input type="submit" name="search" value="Search">
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <h1>De La Salle University - Dasmariñas Thesis Management System</h1>
        <h2>Search Results</h2>

        <?php if (!empty($searchResults)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Chapter 1</th>
                        <th>Title ID</th>
                        <th>Title Name</th>
                        <th>Program</th>
                        <th>Author Last Name</th>
                        <th>Author First Name</th>
                        <th>Adviser Last Name</th>
                        <th>Adviser First Name</th>
                    </tr>
                </thead>
                <tbody>
    <?php foreach ($searchResults as $row): ?>
        <tr>
        <td>
    <a href="viewfile.php?title_id=<?php echo urlencode($row['TITLE_ID']); ?>">
        <button class="view-chapter-btn">View Chapter 1</button>
    </a>
</td>

            <td><?php echo htmlspecialchars($row['TITLE_ID']); ?></td>
            <td><?php echo $row['TITLE_NAME']; ?></td>
            <td><?php echo $row['PROGRAM']; ?></td>
            <td><?php echo $row['AUTHOR_LAST_NAME']; ?></td>
            <td><?php echo $row['AUTHOR_FIRST_NAME']; ?></td>
            <td><?php echo $row['ADVISER_LAST_NAME']; ?></td>
            <td><?php echo $row['ADVISER_FIRST_NAME']; ?></td>
        </tr>
    <?php endforeach; ?>
</tbody>

            </table>
        <?php else: ?>
            <p>No matching records found.</p>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date('Y'); ?> De La Salle University - Dasmariñas. All rights reserved.</p>
    </footer>

</body>
</html>