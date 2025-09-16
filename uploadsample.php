<?php
// Universal variable for file upload: $_FILES
//print_r($_FILES);

// Declare the file to be uploaded
$finfo = new Finfo(FILEINFO_MIME_TYPE);
$mime_type = $finfo->file($_FILES["file"]["tmp_name"]);

// Declare the accepted file type (PDF)
$mime_types = ["application/pdf"];

// Validate the file
if (!in_array($mime_type, $mime_types)) {
    exit("File type is not supported. Only PDF files are allowed.");
}

// If no error, upload the file to the destination folder
$filename = $_FILES["file"]["name"];
$filesize = $_FILES["file"]["size"];
$destination = __DIR__ . "/uploads/" . $filename;

// Move the file to the destination folder
if (!move_uploaded_file($_FILES["file"]["tmp_name"], $destination)) {
    exit("Failed to upload the file.");
}

// Check for errors
if ($_FILES["file"]["error"] == 0) {
    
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

    // Fetch the latest TITLE_ID
    $get_last_id_sql = "SELECT TOP 1 TITLE_ID FROM TITLE ORDER BY TITLE_ID DESC";
    $last_id_result = sqlsrv_query($conn, $get_last_id_sql);
    if ($last_id_result === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $last_id_row = sqlsrv_fetch_array($last_id_result, SQLSRV_FETCH_ASSOC);
    if (!$last_id_row) {
        exit("Failed to retrieve TITLE_ID.");
    }
    $last_id = $last_id_row['TITLE_ID'];

    // Use parameterized query to prevent SQL injection
    $sql = "INSERT INTO FILE_UPLOAD (FILE_NAME, FILE_SIZE, FILE_PATH, TITLE_ID) VALUES (?, ?, ?, ?)";
    $params = [$filename, $filesize, $destination, $last_id];
    $results = sqlsrv_query($conn, $sql, $params);

    if (!$results) {
        die(print_r(sqlsrv_errors(), true));
    }
} else {
    echo 'An error occurred during the upload.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload Success</title>
    <style>
body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f4f4; /* Light grey background */
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.container {
    width: 80%;
    max-width: 600px;
    padding: 30px;
    background-color: #ffffff; /* White background for the content box */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    border-radius: 15px;
    text-align: center;
    border: 2px solid #007A33; /* DLSU Green Border */
}

h1 {
    color: #007A33; /* DLSU Green for headings */
    font-size: 36px;
    font-weight: bold;
    margin-bottom: 20px;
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
    margin-top: 20px;
    font-size: 14px;
    color: #333;
}

.footer a {
    color: #007A33; /* DLSU Green for footer links */
    text-decoration: none;
}

.footer a:hover {
    text-decoration: underline;
}

    </style>
</head>
<body>
    <div class="container">
        <h1>File Upload Success</h1>
        <?php
        if ($_FILES["file"]["error"] == 0) {
            echo '<div class="alert alert-success">File Upload Successful</div>';
            echo '<div class="alert alert-info">File Name: ' . htmlspecialchars($filename) . '</div>';
            echo '<div class="alert alert-info">File Type: ' . htmlspecialchars($mime_type) . '</div>';
            echo '<div class="alert alert-info">File Size: ' . formatSize($filesize) . '</div>';
        } else {
            echo '<div class="alert alert-danger">An error occurred during the upload.</div>';
        }

        function formatSize($size) {
            if ($size >= 1073741824) {
                $size = number_format($size / 1073741824, 2) . ' GB';
            } elseif ($size >= 1048576) {
                $size = number_format($size / 1048576, 2) . ' MB';
            } elseif ($size >= 1024) {
                $size = number_format($size / 1024, 2) . ' KB';
            } else {
                $size = $size . ' bytes';
            }
            return $size;
        }
        ?>
        <div class="footer">
            <p>&copy; <?php echo date("Y"); ?> De La Salle University. All rights reserved.</p>
            <p><a href="https://www.dlsu.edu.ph">Visit DLSU Website</a></p>
        </div>
    </div>
</body>
</html>
