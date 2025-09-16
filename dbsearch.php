<?php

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

// Get the search query and selected radio button value
$searchQuery = isset($_GET['search']) ? $_GET['search'] : '';
$reportSelection = isset($_GET['report']) ? $_GET['report'] : '';

// Modify the query based on the selected report type and search query
$sql = "SELECT t.TITLE_ID, t.TITLE_NAME, t.PROGRAM, a.LAST_NAME, a.FIRST_NAME, adv.FIRST_NAME AS ADVISER_FIRST_NAME, adv.LAST_NAME AS ADVISER_LAST_NAME
        FROM TITLE t
        JOIN AUTHOR a ON t.TITLE_ID = a.TITLE_ID
        LEFT JOIN ADVISER adv ON t.TITLE_ID = adv.TITLE_ID
        WHERE a.AUTHOR_ID = (
            SELECT MIN(a2.AUTHOR_ID)
            FROM AUTHOR a2 
            WHERE a2.TITLE_ID = t.TITLE_ID
        )";

// Add the condition to check if the search query is not empty
if ($reportSelection === "title.php" && $searchQuery) {
    $sql .= " AND t.TITLE_NAME LIKE ?";
    $params = array('%' . $searchQuery . '%');
} elseif ($reportSelection === "program.php" && $searchQuery) {
    $sql .= " AND t.PROGRAM LIKE ?";
    $params = array('%' . $searchQuery . '%');
} elseif ($reportSelection === "authorln.php" && $searchQuery) {
    $sql .= " AND (a.LAST_NAME LIKE ? OR a.FIRST_NAME LIKE ?)";
    $params = array('%' . $searchQuery . '%', '%' . $searchQuery . '%');
} elseif ($reportSelection === "adviserln.php" && $searchQuery) {
    $sql .= " AND (adv.LAST_NAME LIKE ? OR adv.FIRST_NAME LIKE ?)";
    $params = array('%' . $searchQuery . '%', '%' . $searchQuery . '%');
} else {
    $params = array(); // If search query is empty, no additional filter
}

// Only execute the main query if there are search parameters
$result = $params ? sqlsrv_query($conn, $sql, $params) : sqlsrv_query($conn, $sql);

// Modify the query for counting filtered records based on search criteria
$countSql = "SELECT COUNT(*) AS totalcount
             FROM TITLE t
             JOIN AUTHOR a ON t.TITLE_ID = a.TITLE_ID
             LEFT JOIN ADVISER adv ON t.TITLE_ID = adv.TITLE_ID
             WHERE a.AUTHOR_ID = (
                 SELECT MIN(a2.AUTHOR_ID)
                 FROM AUTHOR a2
                 WHERE a2.TITLE_ID = t.TITLE_ID
             )";

// Ensure correct params are used for counting
$countParams = array();

if ($reportSelection === "title.php" && $searchQuery) {
    $countSql .= " AND t.TITLE_NAME LIKE ?";
    $countParams = array('%' . $searchQuery . '%');
} elseif ($reportSelection === "program.php" && $searchQuery) {
    $countSql .= " AND t.PROGRAM LIKE ?";
    $countParams = array('%' . $searchQuery . '%');
} elseif ($reportSelection === "authorln.php" && $searchQuery) {
    $countSql .= " AND (a.LAST_NAME LIKE ? OR a.FIRST_NAME LIKE ?)";
    $countParams = array('%' . $searchQuery . '%', '%' . $searchQuery . '%');
} elseif ($reportSelection === "adviserln.php" && $searchQuery) {
    $countSql .= " AND (adv.LAST_NAME LIKE ? OR adv.FIRST_NAME LIKE ?)";
    $countParams = array('%' . $searchQuery . '%', '%' . $searchQuery . '%');
} else {
    // No search query, show 0 results
    $countSql .= " AND 1=0"; // This will effectively return 0 results if no search query is provided
}

$countResult = sqlsrv_query($conn, $countSql, $countParams);
$totalcount = sqlsrv_fetch_array($countResult);

// Ensure the correct result count
if ($totalcount === false) {
    $totalcount = ['totalcount' => 0]; // Default to 0 if no results are found
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Complete List</title>
    <style>
 body {
    font-family: 'Arial', sans-serif;
    background-color: white;
    margin: 0;
    padding: 0;
    text-align: center;
    background-image: url('bg.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

h1 {
    color: white;
    font-size: 2.5em;
    margin-top: 20px;
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
}

.btn {
    background-color: #006747; /* DLSU dark green */
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    font-size: 16px;
    transition: background-color 0.3s;
}

.btn:hover {
    background-color: #003e3e; /* Hover effect with a darker green */
}

table {
    width: 80%;
    margin: 30px auto;
    border-collapse: collapse;
    background-color: rgba(255, 255, 255, 0.9); /* Set a solid background color for the table */
    border-radius: 10px; /* Rounded corners for the table */
}

th, td {
    padding: 10px;
    text-align: left;
    border: 1px solid #ddd;
}

th {
    background-color: #006747;
    color: white;
}

td {
    background-color: #f9f9f9; /* Lighter background color for table rows */
}

.filter {
    margin-top: 20px;
    text-align: center;
}

/* Custom styles for the select dropdown */
select {
    font-size: 16px;
    padding: 10px;
    background-color: #fff;
    color: #333;
    border: 1px solid #006747;
    border-radius: 5px;
    width: 250px;
    cursor: pointer;
    transition: background-color 0.3s ease, border-color 0.3s ease;
}

select:focus {
    outline: none;
    background-color: #f4f4f4;
    border-color: #007B52;
}

option {
    padding: 10px;
}

/* Search Button */
.search-button {
    background-color: #006747;  /* DLSU dark green */
    color: white;
    padding: 12px 30px;  /* Slightly larger padding for better size */
    border: none;
    border-radius: 8px;  /* Rounded corners */
    font-size: 16px;
    font-weight: bold;  /* Bold text for emphasis */
    cursor: pointer;
    text-transform: uppercase;  /* Uppercase text for more impact */
    transition: background-color 0.3s ease, transform 0.2s ease;  /* Smooth transition */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);  /* Soft shadow for depth */
}

/* Hover effect */
.search-button:hover {
    background-color: #004e3c;  /* Darker green when hovered */
    transform: translateY(-2px);  /* Slight lift effect */
}

/* Active state (when clicked) */
.search-button:active {
    background-color: #003e2d;  /* Even darker green when clicked */
    transform: translateY(2px);  /* Slight press-down effect */
}

/* Focus state */
.search-button:focus {
    outline: none;
    box-shadow: 0 0 10px rgba(0, 139, 139, 0.5);  /* Glow effect when focused */
}

/* Styles for the search input field */
.search-bar {
    margin: 20px 0;
    padding: 10px;
    font-size: 16px;
    border-radius: 5px;
    border: 1px solid #006747;
    width: 60%;
    max-width: 400px;
    background-color: rgba(255, 255, 255, 0.7);
    transition: background-color 0.3s;
}

.search-bar:focus {
    background-color: rgba(255, 255, 255, 1);
    outline: none;
}

/* Styled submit button */
.search-btn {
    background-color: #006747;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s;
    display: inline-block;
    margin-top: 10px;
}

.search-btn:hover {
    background-color: #003e3e;
}

/* Result Count Box */
.result-count-box {
    background: linear-gradient(135deg, #006747, #007B52);
    color: white;
    font-size: 16px;
    font-weight: bold;
    padding: 20px;
    width: 250px;
    margin: 30px auto;
    border-radius: 12px;
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    text-align: center;
    transform: translateY(10px);
    animation: popIn 0.5s ease-in-out;
}

/* Styling radio buttons */
.report-radio {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
    color: white;
}

.report-radio input[type="radio"] {
    accent-color: #006747; /* Change radio button accent color to match the La Salle green */
    cursor: pointer;
    width: 20px;
    height: 20px;
}

.report-radio label {
    color: white;
    font-size: 16px;
    cursor: pointer;
}

.report-radio input[type="radio"]:checked + label {
    font-weight: bold;
    color: #007B52; /* Highlight selected option */
}

@keyframes popIn {
    0% { transform: scale(0); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}

.footer {
    background-color: #006747;
    color: white;
    padding: 20px 0;
    position: fixed;
    bottom: 0;
    width: 100%;
    text-align: center;
}

.footer p {
    margin: 0;
}
/* Dashboard Button */
.dashboard-button {
    background-color: #006747;  /* DLSU dark green */
    color: white;
    padding: 12px 30px;  /* Slightly larger padding for better size */
    border: none;
    border-radius: 8px;  /* Rounded corners */
    font-size: 16px;
    font-weight: bold;  /* Bold text for emphasis */
    cursor: pointer;
    text-transform: uppercase;  /* Uppercase text for more impact */
    transition: background-color 0.3s ease, transform 0.2s ease;  /* Smooth transition */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);  /* Soft shadow for depth */
    text-decoration: none;  /* Remove underline for the anchor */
}

/* Hover effect */
.dashboard-button:hover {
    background-color: #004e3c;  /* Darker green when hovered */
    transform: translateY(-2px);  /* Slight lift effect */
}

/* Active state (when clicked) */
.dashboard-button:active {
    background-color: #003e2d;  /* Even darker green when clicked */
    transform: translateY(2px);  /* Slight press-down effect */
}

/* Focus state */
.dashboard-button:focus {
    outline: none;
    box-shadow: 0 0 10px rgba(0, 139, 139, 0.5);  /* Glow effect when focused */
}

/* Total Records Box */
.total-count-box {
    background: linear-gradient(135deg, #006747, #007B52);  /* Green gradient */
    color: white;
    font-size: 18px;  /* Increased font size for better visibility */
    font-weight: bold;
    padding: 15px 30px;  /* Adjust padding for a more balanced box */
    width: 300px;  /* Set a specific width */
    margin: 30px auto;
    border-radius: 12px;  /* Rounded corners */
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);  /* Shadow for depth */
    text-align: center;
    transform: translateY(10px);
    animation: popIn 0.5s ease-in-out;  /* Pop-in animation */
    font-family: 'Arial', sans-serif;  /* Use a clean font */
}

/* Pop-in animation */
@keyframes popIn {
    0% { transform: scale(0); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}


    </style>
    <script>
        // Function to handle the search and update the URL
        function updateURL() {
            var selectedReport = document.querySelector('input[name="report"]:checked');
            var searchQuery = document.getElementById("search").value;
            var url = window.location.pathname + '?report=' + selectedReport.value + '&search=' + encodeURIComponent(searchQuery);
            window.history.pushState({ path: url }, '', url);
            loadResults(); // Reload the results based on the updated URL
        }

        // Function to reload the results dynamically after the search
        function loadResults() {
            var selectedReport = document.querySelector('input[name="report"]:checked');
            var searchQuery = document.getElementById("search").value;
            var form = document.createElement("form");
            form.method = "GET";
            form.action = window.location.pathname;
            
            var inputReport = document.createElement("input");
            inputReport.type = "hidden";
            inputReport.name = "report";
            inputReport.value = selectedReport.value;
            form.appendChild(inputReport);

            var inputSearch = document.createElement("input");
            inputSearch.type = "hidden";
            inputSearch.name = "search";
            inputSearch.value = searchQuery;
            form.appendChild(inputSearch);

            document.body.appendChild(form);
            form.submit();
        }

        // Function to handle the search button click event
        function handleSearchButtonClick() {
            var searchQuery = document.getElementById("search").value;
            updateURL(); // Update URL based on search
            loadResults(); // Load results after the search is made
        }

        // Attach event listeners on window load
        window.onload = function () {
            var searchButton = document.getElementById("searchButton");
            searchButton.addEventListener('click', handleSearchButtonClick);

            var radios = document.querySelectorAll('input[name="report"]');
            radios.forEach(function (radio) {
                radio.addEventListener('change', updateURL);
            });
        }
    </script>
</head>
<body>

    <h1>Thesis Report Table</h1>

    <!-- Search bar -->
    <div class="search-container">
        <input type="text" id="search" class="search-bar" placeholder="(ex. Title Arduino ex. Program Computer Engineering)" value="<?php echo $searchQuery; ?>">
        <button id="searchButton" class="search-button">Search</button>
    </div>

    <!-- Radio buttons to select a report -->
    <div class="report-radio">
        <input type="radio" id="report1" name="report" value="report.php" class="radio-label" <?php echo ($reportSelection == "report.php") ? 'checked' : ''; ?>>
        <label for="report1">All</label>

        <input type="radio" id="report2" name="report" value="title.php" class="radio-label" <?php echo ($reportSelection == "title.php") ? 'checked' : ''; ?>>
        <label for="report2">Title</label>

        <input type="radio" id="report3" name="report" value="program.php" class="radio-label" <?php echo ($reportSelection == "program.php") ? 'checked' : ''; ?>>
        <label for="report3">Program</label>

        <input type="radio" id="report4" name="report" value="authorln.php" class="radio-label" <?php echo ($reportSelection == "authorln.php") ? 'checked' : ''; ?>>
        <label for="report4">Author</label>

        <input type="radio" id="report5" name="report" value="adviserln.php" class="radio-label" <?php echo ($reportSelection == "adviserln.php") ? 'checked' : ''; ?>>
        <label for="report5">Adviser</label>
    </div>

    <!-- Table for displaying results -->
    <table>
    <thead>
        <?php
        // Output column headers based on selected report
        if ($reportSelection == "report.php" || $reportSelection == "title.php") {
            echo '<tr><th>TitleID</th><th>Title</th><th>Program</th><th>Author Last Name</th><th>Author First Name</th></tr>';
        } elseif ($reportSelection == "program.php") {
            echo '<tr><th>Program</th><th>TitleID</th><th>Title</th><th>Author Last Name</th><th>Author First Name</th></tr>';
        } elseif ($reportSelection == "authorln.php") {
            echo '<tr><th>Author First Name</th><th>Author Last Name</th><th>TitleID</th><th>Title</th></tr>';
        } elseif ($reportSelection == "adviserln.php") {
            echo '<tr><th>Adviser First Name</th><th>Adviser Last Name</th><th>TitleID</th><th>Title</th></tr>';
        }
        ?>
    </thead>

    <tbody>
<?php
while ($rows = sqlsrv_fetch_array($result)) {
    $titleId = $rows['TITLE_ID'];
    $filePath = '/uploads_manu/' . $titleId . '.pdf'; // Path to the file on the server

    // Modify the download link to point to downloadfile.php
    $downloadLink = 'downloadfile.php?titleId=' . $titleId;

    echo '<tr>'; // Removed the onclick from here

    if ($reportSelection == "report.php" || $reportSelection == "title.php") {
        echo '<td>' . $titleId . '</td>
              <td>' . $rows['TITLE_NAME'] . '</td>
              <td>' . $rows['PROGRAM'] . '</td>
              <td>' . $rows['LAST_NAME'] . '</td>
              <td>' . $rows['FIRST_NAME'] . '</td>'; // Button to download PDF
    } elseif ($reportSelection == "program.php") {
        echo '<td>' . $rows['PROGRAM'] . '</td>
              <td>' . $titleId . '</td>
              <td>' . $rows['TITLE_NAME'] . '</td>
              <td>' . $rows['LAST_NAME'] . '</td>
              <td>' . $rows['FIRST_NAME'] . '</td>';
    } elseif ($reportSelection == "authorln.php") {
        echo '<td>' . $rows['FIRST_NAME'] . '</td>
              <td>' . $rows['LAST_NAME'] . '</td>
              <td>' . $titleId . '</td>
              <td>' . $rows['TITLE_NAME'] . '</td>';
    } elseif ($reportSelection == "adviserln.php") {
        echo '<td>' . $rows['ADVISER_FIRST_NAME'] . '</td>
              <td>' . $rows['ADVISER_LAST_NAME'] . '</td>
              <td>' . $titleId . '</td>
              <td>' . $rows['TITLE_NAME'] . '</td>';
    }

    echo '</tr>';
}
?>
</tbody>




</table>


    

    <!-- Display total count of results -->
    <div class="total-count-box">
        Total Records: <?php echo $totalcount['totalcount']; ?>
    </div><!-- Dashboard Button -->
<a href="nav.php">
    <button class="dashboard-button">Dashboard</button>
</a>
<a href="reportsearch.php">
    <button class="dashboard-button">Download Manuscript</button>
</a>

<div class="footer">
        <p>&copy; <?php echo date('Y'); ?> De La Salle University - Dasmariñas</p>
    </div>
</body>
</html>
