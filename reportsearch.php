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
        SELECT * FROM RankedResults WHERE RowNum = 1";
    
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
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f4f9;
        margin: 0;
        padding: 0;
        text-align: center;
    }

    /* Search Bar Styles */
    .search-bar {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 20px;
    }

    .search-bar input[type="text"] {
        padding: 12px 15px;
        font-size: 1.1em;
        border: 2px solid #ddd;
        border-radius: 5px;
        width: 300px;
    }

    .search-bar input[type="submit"] {
        background-color: #004b38;
        color: white;
        padding: 12px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1.1em;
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
        font-size: 3.5em;
        margin-bottom: 20px;
    }

    h2 {
        color: #004b38; /* Dark green */
        font-size: 2.5em;
        margin-top: 0;
    }

    /* Table Styles */
    table {
        width: 100%;
        margin-top: 30px;
        border-collapse: collapse;
        background-color: #ffffff;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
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

    .view-chapter-btn {
        background-color: #006747;
        color: white;
        border: none;
        padding: 8px 15px;
        font-size: 1em;
        cursor: pointer;
        border-radius: 5px;
    }

    .view-chapter-btn:hover {
        background-color: #004b38;
    }

    .no-results {
        font-size: 1.2em;
        color: #444;
    }
    </style>
</head>
<body>
<header>
    <nav style="background-color: #004b38; color: white; padding: 20px; width: 100%; display: flex; justify-content: flex-start; align-items: center;">
        <!-- Dashboard Button on the Left Side -->
        <a href="nav.php">
            <button type="button" style="background-color: #006747; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-size: 1.1em;">
                Dashboard
            </button>
        </a>
    </nav>
</header>


    <!-- Main Content -->
    <div class="container">
        <h1>De La Salle University - Dasmariñas Thesis Management System</h1>
            <!-- Search Bar -->
    <div class="search-bar">
        <form method="POST">
            <input type="text" name="title_id" placeholder="Search Title or Keyword" value="<?php echo htmlspecialchars($searchKeyword); ?>" required>
            <input type="submit" name="search" value="Search">
        </form>
    </div>
        <h2>Search Results</h2>

        <?php if (!empty($searchResults)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Manuscript</th>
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
                                <a href="downloadfile.php?titleId=<?php echo urlencode($row['TITLE_ID']); ?>">
                                    <button class="view-chapter-btn">Download Manuscript</button>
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
            <p class="no-results">No matching records found.</p>
        <?php endif; ?>
    </div>

    <footer style="background-color: #004b38; color: white; text-align: center; padding: 5px; position: fixed; bottom: 0; width: 100%;">
    <p>&copy; 2024 De La Salle University - Dasmariñas. All rights reserved.</p>
</footer>


</body>
</html>
