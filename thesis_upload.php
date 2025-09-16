<?php

// Database connection
$serverName = "LAPTOP-9RL09P47\SQLEXPRESS";
$connectionOptions = [
    "Database" => "Webapp1",
    "Uid" => "",
    "PWD" => "",
];
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Latest Title ID
$get_last_id_sql = "SELECT TOP 1 TITLE_ID FROM TITLE ORDER BY TITLE_ID DESC";
$last_id_result = sqlsrv_query($conn, $get_last_id_sql);

if ($last_id_result === false) {
    die(print_r(sqlsrv_errors(), true));
}

$last_id_row = sqlsrv_fetch_array($last_id_result, SQLSRV_FETCH_ASSOC);
$last_id = $last_id_row ? $last_id_row['TITLE_ID'] : null;

// Declare the file to be uploaded
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime_type_chap1 = $finfo->file($_FILES["Chap1_pdf"]["tmp_name"]);
$mime_type_manu = $finfo->file($_FILES["Manu_pdf"]["tmp_name"]);

// Declare the accepted file type (PDF)
$mime_types = ["application/pdf"];

// Validate the file
if (!in_array($mime_type_chap1, $mime_types) && !in_array($mime_type_manu, $mime_types)) {
    $upload_status = "File type is not supported. Only PDF files are allowed.";
    exit($upload_status);
}

// If no error, upload the file to the destination folder
$filename_chap1 = $_FILES["Chap1_pdf"]["name"];
$filename_manu = $_FILES["Manu_pdf"]["name"];

$filesize_chap1 = $_FILES["Chap1_pdf"]["size"];
$filesize_manu = $_FILES["Manu_pdf"]["size"];

$destination_chap1 = __DIR__ . "/uploads/" . $filename_chap1;
$destination_manu = __DIR__ . "/uploads_manu/" . $filename_manu;

// Move the file to the destination folder
if (!move_uploaded_file($_FILES["Chap1_pdf"]["tmp_name"], $destination_chap1) || !move_uploaded_file($_FILES["Manu_pdf"]["tmp_name"], $destination_manu)) {
    $upload_status = "Failed to upload the file.";
    exit($upload_status);
}

// Check for errors for Chap1_pdf and Manu_pdf
if ($_FILES["Chap1_pdf"]["error"] == 0 && $_FILES["Manu_pdf"]["error"] == 0) {
    $upload_status = 'Upload Success';

    // Record the file path for Chapter 1
    $sql_chap1 = "INSERT INTO FILE_UPLOAD (FILE_NAME, FILE_SIZE, FILE_PATH, TITLE_ID) VALUES (?, ?, ?, ?)";
    $params_chap1 = [$filename_chap1, $filesize_chap1, $destination_chap1, $last_id];
    $results_chap1 = sqlsrv_query($conn, $sql_chap1, $params_chap1);

    // Record the file path for Manuscript
    $sql_manu = "INSERT INTO MANU (File_Name, File_Size, File_Path, Title_ID) VALUES (?, ?, ?, ?)";
    $params_manu = [$filename_manu, $filesize_manu, $destination_manu, $last_id];
    $results_manu = sqlsrv_query($conn, $sql_manu, $params_manu);

    if ($results_chap1 && $results_manu) {
        $upload_status .= ' - Upload to DB is successful';
    } else {
        $upload_status = 'Error: ' . print_r(sqlsrv_errors(), true);
    }
} else {
    $upload_status = 'An error occurred during the upload.';
}

// Get the most recent file upload data for Chapter 1
$get_file_data_sql_chap1 = "SELECT * FROM FILE_UPLOAD WHERE Title_ID = ? AND File_Name = ?";
$file_data_result_chap1 = sqlsrv_query($conn, $get_file_data_sql_chap1, array($last_id, $filename_chap1));

if ($file_data_result_chap1 === false) {
    die(print_r(sqlsrv_errors(), true));
}

$file_data_row_chap1 = sqlsrv_fetch_array($file_data_result_chap1, SQLSRV_FETCH_ASSOC);

// Get the most recent file upload data for Manuscript
$get_file_data_sql_manu = "SELECT * FROM MANU WHERE Title_ID = ? AND File_Name = ?";
$file_data_result_manu = sqlsrv_query($conn, $get_file_data_sql_manu, array($last_id, $filename_manu));

if ($file_data_result_manu === false) {
    die(print_r(sqlsrv_errors(), true));
}

$file_data_row_manu = sqlsrv_fetch_array($file_data_result_manu, SQLSRV_FETCH_ASSOC);

// Store the values in variables for Chapter 1
$file_id_chap1 = $file_data_row_chap1['FILE_ID'];
$file_name_chap1 = $file_data_row_chap1['FILE_NAME'];
$file_size_chap1 = $file_data_row_chap1['FILE_SIZE'];
$file_path_chap1 = $file_data_row_chap1['FILE_PATH'];
$title_id_chap1 = $file_data_row_chap1['TITLE_ID'];

// Store the values in variables for Manuscript
$file_id_manu = $file_data_row_manu['FILE_ID'];
$file_name_manu = $file_data_row_manu['FILE_NAME'];
$file_size_manu = $file_data_row_manu['FILE_SIZE'];
$file_path_manu = $file_data_row_manu['FILE_PATH'];
$title_id_manu = $file_data_row_manu['TITLE_ID'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload Success</title>
    <link rel="stylesheet" href="uploads.css">
</head>
<style>
    body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f4f4; /* Light grey background */
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.container {
    width: 90%;
    max-width: 800px;
    padding: 20px;
    background-color: #ffffff; /* White background for the content box */
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    border: 2px solid #007A33; /* DLSU Green Border */
    text-align: left;
}

h1, h2 {
    color: #007A33; /* DLSU Green for headings */
    font-weight: bold;
    margin-bottom: 20px;
}

h1 {
    font-size: 36px;
}

h2 {
    font-size: 28px;
    margin-top: 30px;
}

p {
    margin: 10px 0;
    line-height: 1.5;
    color: #333333; /* Dark text for readability */
}

strong {
    color: #007A33; /* Highlight key labels */
}

button.back-button {
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    color: #ffffff;
    background-color: #007A33; /* DLSU Green for buttons */
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-transform: uppercase;
    transition: background-color 0.3s ease;
}

button.back-button:hover {
    background-color: #005a24; /* Darker green for hover effect */
}

.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
    font-weight: bold;
}

.alert-success {
    background-color: #007A33; /* DLSU Green */
    color: white;
}

.alert-info {
    background-color: #28a745; /* A lighter green for info */
    color: white;
}

.alert-danger {
    background-color: #d9534f; /* Red color for error */
    color: white;
}

.footer {
    margin-top: 30px;
    font-size: 14px;
    text-align: center;
    color: #333333;
}

.footer a {
    color: #007A33; /* DLSU Green for footer links */
    text-decoration: none;
}

.footer a:hover {
    text-decoration: underline;
}

</style>

<body>
    <div class="container">

    <form action="thesis_success.php" method="get">
    <button type="button" class="back-button" onclick="window.location.href='nav.php';">Back</button>
</form>


        <h1>File Upload Details</h1>

        <!-- Display Chapter 1 details -->
        <h2>Chapter 1</h2>
        <p><strong>Status:</strong> <?php echo $upload_status; ?></p>
        <p><strong>File ID:</strong> <?php echo $file_id_chap1; ?></p>
        <p><strong>File Name:</strong> <?php echo $file_name_chap1; ?></p>
        <p><strong>File Size:</strong> <?php echo $file_size_chap1; ?> bytes</p>
        <p><strong>File Path:</strong> <?php echo $file_path_chap1; ?></p>
        <p><strong>Title ID:</strong> <?php echo $title_id_chap1; ?></p>

        <!-- Display Manuscript details -->
        <h2>Manuscript</h2>
        <p><strong>Status:</strong> <?php echo $upload_status; ?></p>
        <p><strong>File ID:</strong> <?php echo $file_id_manu; ?></p>
        <p><strong>File Name:</strong> <?php echo $file_name_manu; ?></p>
        <p><strong>File Size:</strong> <?php echo $file_size_manu; ?> bytes</p>
        <p><strong>File Path:</strong> <?php echo $file_path_manu; ?></p>
        <p><strong>Title ID:</strong> <?php echo $title_id_manu; ?></p>
    </div>
</body>

</html>