<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$serverName = "LAPTOP-9RL09P47\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "Webapp1",
    "Uid" => "",  // Add username if required
    "PWD" => ""   // Add password if required
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Check if `titleId` is set in the URL
if (isset($_GET['titleId']) && !empty($_GET['titleId'])) {
    $titleId = $_GET['titleId'];

    // Fetch the file path and file name based on the `titleId`
    $sql = "SELECT FILE_PATH, FILE_NAME FROM MANU WHERE TITLE_ID = ?";
    $params = [$titleId];
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $fileData = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    if ($fileData && isset($fileData['FILE_PATH'], $fileData['FILE_NAME'])) {
        $filePath = $fileData['FILE_PATH'];
        $fileName = $fileData['FILE_NAME'];

        // Check if the file exists
        if (file_exists($filePath)) {
            // Set headers to ensure proper download
            header("Content-Type: application/octet-stream"); // Or set a specific MIME type
            header("Content-Disposition: attachment; filename=\"" . basename($fileName) . "\"");
            header("Content-Length: " . filesize($filePath));
            header("Cache-Control: no-cache, no-store, must-revalidate"); // Prevent caching
            header("Pragma: no-cache");
            header("Expires: 0");

            // Clear the output buffer (if any) before reading the file
            ob_clean();
            flush();

            // Output the file content
            readfile($filePath);
            exit; // End script execution after downloading the file
        } else {
            echo "Error: File not found.";
        }
    } else {
        echo "Error: No file found for the provided titleId.";
    }
} else {
    echo "Error: No titleId provided.";
}
?>
