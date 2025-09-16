<?php
    $serverName="LAPTOP-9RL09P47\SQLEXPRESS";
    $connectionOptions=[
        "Database"=>"Webapp1",
        "Uid"=>"",
        "PWD"=>""
    ];

    $conn=sqlsrv_connect($serverName, $connectionOptions);
    if($conn==false){
        die(print_r(sqlsrv_errors(),true));
    }
    $sql = "SELECT Title_ID FROM TITLE WHERE Title_ID=(SELECT IDENT_CURRENT('TITLE'))";
    $results=sqlsrv_query($conn, $sql);

    $titleid = sqlsrv_fetch_array($results);
?>

<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin-top: 150px;
            padding: 0;
            background-color: #f4f4f9;
            background-image: url('bg.jpg');
            background-size: cover; /* Ensures the image covers the entire background */
            background-position: center; /* Centers the background image */
            background-repeat: no-repeat; /* Prevents the background image from repeating */
            text-align: center;
        }

        h1, h2 {
            color: #003e3e; /* DLSU green for the headings */
            font-family: 'Arial', sans-serif;
        }

        .container {
            max-width: 500px;
            margin: 100px auto;
            padding: 40px;
            background-color: rgba(255, 255, 255, 0.9); /* White with slight opacity */
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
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
        }

        .btn:hover {
            background-color: #003e3e; /* Hover effect with a darker green */
        }
        .upload-form {
            margin-top: 20px;
            padding: 10px;
            background-color: rgba(0, 102, 71, 0.05); /* Light green background for form */
            border-radius: 8px;
        }
        .upload-form input[type="file"] {
            margin-top: 10px;
            margin-bottom: 10px;
            padding: 8px;
            border-radius: 10px;
            border: 1px solid #ccc;
            width: 100%;
            font-size: 20px;
        }
        .upload-form input[type="submit"] {
            background-color: #006747;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        .upload-form input[type="submit"]:hover {
            background-color: #003e3e;
        }

        .footer {
            background-color: #006747; /* De La Salle green */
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
    </style>
</head>

<body>
    <div class="container">
        <h1>Registration Successful</h1>
        <h2>Your Title ID is: <?php echo $titleid['Title_ID']; ?></h2>
        <br>
<!-- New Form for File Upload -->
<form action="thesis_upload.php" method="post" enctype="multipart/form-data">
            <h3>Upload Thesis Documents:</h3>
            <p>Thesis Chapter 1:</p>
            <input type="file" name="Chap1_pdf" id="Chap1_pdf">
            <br><br>
            <p>Thesis Manuscript:</p>
            <input type="file" name="Manu_pdf" id="Manu_pdf">
            <br><br>
            <button type="submit" class="upload-button" name="submit">Upload File</button>
        </form>
        <br><br>

        <a href="nav.php" class="btn">Go to Dashboard</a>
 
        <!-- Edit Button Added -->
        <a href="update.php" class="btn">Edit Registration</a>
    </div>

    <div class="footer">
        <p>&copy; <?php echo date('Y'); ?> De La Salle University - Dasmariñas</p>
    </div>
</body>

</html>
