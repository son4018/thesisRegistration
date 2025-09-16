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

$sql = "SELECT a.FIRST_NAME AS ADVISER_FIRST_NAME, a.LAST_NAME AS ADVISER_LAST_NAME, t.TITLE_ID, t.TITLE_NAME
        FROM ADVISER a
        JOIN TITLE t ON t.TITLE_ID = a.TITLE_ID
        WHERE a.ADVISER_ID = (
            SELECT MIN(a2.ADVISER_ID)
            FROM ADVISER a2 
            WHERE a2.TITLE_ID = t.TITLE_ID
        );";
$result = sqlsrv_query($conn, $sql);

$sql2 = "SELECT COUNT(TITLE_NAME) AS totalcount FROM TITLE";
$result2 = sqlsrv_query($conn, $sql2);
$totalcount = sqlsrv_fetch_array($result2);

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
            font-family: 'Georgia', serif;
            background: linear-gradient(to right, #f0f4f8, #ffffff);
            background-image: url('clentbg.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: #333;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        h1 {
            font-size: 3em;
            color: #006747; /* De La Salle green */
            margin-top: 50px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: rgba(255, 255, 255, 0.9);
            border: 3px solid #006747; /* Green border */
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #006747; /* De La Salle green */
            color: white;
        }

        td {
            background-color: #f4f4f9;
        }

        .total-count-box {
            width: 300px;
            margin: 30px auto;
            padding: 20px;
            background-color: #006747;
            color: white;
            font-size: 1.5em;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h5 {
            font-size: 1.2em;
            color: #006747; /* De La Salle green */
            margin-top: 20px;
        }

        /* Styles for the form and radio buttons */
        .form-container {
            margin: 20px;
        }

        input[type="radio"] {
            margin-right: 10px;
        }

        input[type="submit"] {
            background-color: #006747;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #004d33;
        }

        /* Style for the radio buttons */
        .report-radio {
            font-size: 1.1em;
            margin: 10px;
            color: #006747;
        }

        .report-radio input {
            margin-right: 10px;
        }

        .radio-label {
            font-size: 1.1em;
            margin-right: 20px;
        }
    </style>
    <script>
        function submitForm() {
            var selectedReport = document.querySelector('input[name="report"]:checked');
            if (selectedReport) {
                window.location.href = selectedReport.value;  // Redirect based on selected radio button value
            }
        }
    </script>
</head>
<body>

    <h1>Thesis Report Table</h1>

    <!-- Radio buttons to select a report -->
    <div class="report-radio">
        <input type="radio" id="report1" name="report" value="report.php" class="radio-label">
        <label for="report1">Report</label>

        <input type="radio" id="report2" name="report" value="title.php" class="radio-label">
        <label for="report2">Title</label>

        <input type="radio" id="report3" name="report" value="program.php" class="radio-label">
        <label for="report3">Program</label>

        <input type="radio" id="report4" name="report" value="authorln.php" class="radio-label">
        <label for="report4">Author</label>

        <input type="radio" id="report5" name="report" value="adviserln.php" class="radio-label">
        <label for="report5">Adviser</label>
    </div>

    <button onclick="submitForm()" style="padding: 10px 20px; background-color: #006747; color: white; border: none; border-radius: 5px;">
        Submit
    </button>

    <table>
    <thead>
            <tr>
                <th>Adviser Firstname</th>
                <th>Adviser Lastname</th>
                <th>TitleID</th>
                <th>Title</th>
            </tr>
        </thead>
        <tbody>
            <?php
                while ($rows = sqlsrv_fetch_array($result)) {
                    $fieldname1 = $rows['ADVISER_FIRST_NAME'];
                    $fieldname2 = $rows['ADVISER_LAST_NAME'];
                    $fieldname3 = $rows['TITLE_ID'];
                    $fieldname4 = $rows['TITLE_NAME'];

                    echo '<tr> 
                            <td>' . $fieldname1 . '</td>
                            <td>' . $fieldname2 . '</td>
                            <td>' . $fieldname3 . '</td>
                            <td>' . $fieldname4 . '</td>
                          </tr>';
                }
            ?>
        </tbody>
    </table>

    <div class="total-count-box">
        Total Records: <?php echo $totalcount['totalcount']; ?>
    </div>

</body>
</html>
