<?php

$report = isset($_GET['report']) ? $_GET['report'] : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Filter</title>
</head>
<body>

    <!-- Filter Options (Dropdown) -->
    <form method="GET">
        <label for="report">Select Report:</label>
        <select name="report" id="report" onchange="this.form.submit()">
            <option value="">--Choose a report--</option>
            <option value="report.php" <?php echo ($report === 'report.php') ? 'selected' : ''; ?>>Report</option>
            <option value="title.php" <?php echo ($report === 'title.php') ? 'selected' : ''; ?>>Title</option>
            <option value="program.php" <?php echo ($report === 'program.php') ? 'selected' : ''; ?>>Program</option>
            <option value="authorln.php" <?php echo ($report === 'authorln.php') ? 'selected' : ''; ?>>Author</option>
            <option value="adviserln.php" <?php echo ($report === 'adviserln.php') ? 'selected' : ''; ?>>Adviser</option>
        </select>
    </form>

    <hr>

    <?php
    
    if ($report) {

        $valid_reports = ['report.php', 'title.php', 'program.php', 'authorln.php', 'adviserln.php'];
        
        if (in_array($report, $valid_reports)) {
            include($report); // Include the selected report
        } else {
            echo "<p>Invalid report selected.</p>";
        }
    }
    ?>

</body>
</html>
