<?php
// Database connection
$serverName = "LAPTOP-9RL09P47\SQLEXPRESS";
$connectionOptions = [
    "Database" => "Webapp1",
    "Uid" => "",
    "PWD" => ""
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Check if `title_id` is set in the URL
if (isset($_GET['title_id'])) {
    $titleId = $_GET['title_id'];

    // Fetch the file path based on the `TITLE_ID`
    $sql = "SELECT FILE_PATH, FILE_NAME FROM FILE_UPLOAD WHERE TITLE_ID = ?";
    $params = [$titleId];
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $fileData = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    if ($fileData && isset($fileData['FILE_PATH'])) {
        $filePath = $fileData['FILE_PATH'];
        $fileName = $fileData['FILE_NAME'];

        // Check if the file exists
        if (file_exists($filePath)) {
            // Send headers
            header("Content-Type: application/pdf");
            header("Content-Disposition: inline; filename=\"" . basename($fileName) . "\"");
            header("Content-Length: " . filesize($filePath));

            // Send the file content
            readfile($filePath);
            exit; // End script execution after outputting the file
        } else {
            echo "Error: File not found.";
        }
    } else {
        echo "Error: No file found for the provided TITLE_ID.";
    }
} else {
    echo "Error: No TITLE_ID provided.";
}
?>
