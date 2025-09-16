<?php
// Define the error variables as in the registration form
$titleErr = $author1Err = $author2Err = $author3Err = $author4Err = $adviserErr = $programErr = $yearErr = $submissionErr = $studyErr = $phoneErr = $phonelenErr = $emailErr = "";

// Database connection
$serverName="LAPTOP-9RL09P47\SQLEXPRESS";
$connectionOptions=[ 
    "Database"=>"Webapp1", 
    "Uid"=>"", 
    "PWD"=>""
];

// Connect to the database
$conn=sqlsrv_connect($serverName, $connectionOptions);
if($conn==false) {
    die(print_r(sqlsrv_errors(), true));
}

// Fetch current data if Title_ID is passed via GET
if(isset($_GET['id'])) {
    $titleId = $_GET['id'];

    // Fetch the existing data for pre-filling the form
    $sql = "SELECT * FROM Title WHERE Title_ID = ?";
    $stmt = sqlsrv_prepare($conn, $sql, array(&$titleId));
    sqlsrv_execute($stmt);
    $thesisData = sqlsrv_fetch_array($stmt);

    // Fetch authors, advisers, and contact info based on Title_ID
    $authorsSql = "SELECT * FROM Author WHERE Title_ID = ?";
    $authorsStmt = sqlsrv_prepare($conn, $authorsSql, array(&$titleId));
    sqlsrv_execute($authorsStmt);

    $adviserSql = "SELECT * FROM Adviser WHERE Title_ID = ?";
    $adviserStmt = sqlsrv_prepare($conn, $adviserSql, array(&$titleId));
    sqlsrv_execute($adviserStmt);

    $contactSql = "SELECT * FROM Contact WHERE Title_ID = ?";
    $contactStmt = sqlsrv_prepare($conn, $contactSql, array(&$titleId));
    sqlsrv_execute($contactStmt);

    // Set default values for form fields (pre-filled from DB)
    $title = $thesisData['Title_Name'] ?? '';
    $program = $thesisData['Program'] ?? '';
    $year = $thesisData['School_Year'] ?? '';
    $submission = $thesisData['Date_of_Submission'] ?? '';
    $subject = $thesisData['Subject'] ?? '';

    // Initialize author fields
    $authors = [];
    while ($author = sqlsrv_fetch_array($authorsStmt)) {
        $authors[] = $author;
    }

    // Initialize adviser and contact fields
    $adviser = sqlsrv_fetch_array($adviserStmt);
    $contact = sqlsrv_fetch_array($contactStmt);

    // Extract author, adviser, and contact details
    $authorData = [];
    foreach ($authors as $index => $author) {
        $authorData[$index]['last_name'] = $author['Last_Name'];
        $authorData[$index]['first_name'] = $author['First_Name'];
        $authorData[$index]['middle_name'] = $author['Middle_Name'];
    }

    $adviser_last_name = $adviser['Last_Name'] ?? '';
    $adviser_first_name = $adviser['First_Name'] ?? '';
    $adviser_middle_name = $adviser['Middle_Name'] ?? '';

    $phone = $contact['Phone_Number'] ?? '';
    $email = $contact['Email'] ?? '';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate form inputs
    if ($titleErr == "" && $author1Err == "" && $author2Err == "" && $author3Err == "" && $author4Err == "" && $adviserErr == "" && $programErr == "" && $yearErr == "" && $submissionErr == "" && $studyErr == "" && $phoneErr == "" && $phonelenErr == "" && $emailErr == "") {
        // Update the Title table
        $updateTitle = "UPDATE Title SET Title_Name = ?, Program = ?, School_Year = ?, Date_of_Submission = ?, Subject = ? WHERE Title_ID = ?";
        $params = array($_POST['title'], $_POST['Program'], $_POST['school_year'], $_POST['submission'], $_POST['subject'], $titleId);
        $stmtTitle = sqlsrv_prepare($conn, $updateTitle, $params);
        sqlsrv_execute($stmtTitle);

        // Update the Author table (handling all authors)
        for ($i = 0; $i < 4; $i++) {
            $author_last_name = $_POST["a{$i}l"];
            $author_first_name = $_POST["a{$i}f"];
            $author_middle_name = $_POST["a{$i}m"];

            if ($author_last_name && $author_first_name && $author_middle_name) {
                $updateAuthor = "UPDATE Author SET Last_Name = ?, First_Name = ?, Middle_Name = ? WHERE Title_ID = ? AND Author_ID = ?";
                $paramsAuthor = array($author_last_name, $author_first_name, $author_middle_name, $titleId, $i + 1);
                $stmtAuthor = sqlsrv_prepare($conn, $updateAuthor, $paramsAuthor);
                sqlsrv_execute($stmtAuthor);
            }
        }

        // Update Adviser information
        $updateAdviser = "UPDATE Adviser SET Last_Name = ?, First_Name = ?, Middle_Name = ? WHERE Title_ID = ?";
        $paramsAdviser = array($_POST['ad_l'], $_POST['ad_f'], $_POST['ad_m'], $titleId);
        $stmtAdviser = sqlsrv_prepare($conn, $updateAdviser, $paramsAdviser);
        sqlsrv_execute($stmtAdviser);

        // Update Contact information
        $updateContact = "UPDATE Contact SET Phone_Number = ?, Email = ? WHERE Title_ID = ?";
        $paramsContact = array($_POST['phone'], $_POST['email'], $titleId);
        $stmtContact = sqlsrv_prepare($conn, $updateContact, $paramsContact);
        sqlsrv_execute($stmtContact);

        // Redirect to a success page or reload after saving
        header("Location: success.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Thesis Information</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            background-image: url('bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 40px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #006747;
            font-size: 32px;
            margin-bottom: 20px;
            text-align: center;
        }

        h2 {
            color: #006747;
            font-size: 24px;
            margin-bottom: 15px;
            border-bottom: 2px solid #006747;
            padding-bottom: 5px;
        }

        label {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            display: block;
            margin-bottom: 5px;
        }

        input,
        select,
        button {
            padding: 12px;
            margin-bottom: 20px;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 16px;
            box-sizing: border-box;
        }

        .contact-fields {
            display: flex;
            gap: 20px;
        }

        .contact-fields .field {
            width: 48%;
        }

        .flex-group {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .flex-group input {
            flex: 1;
            min-width: 30%;
        }

        button {
            background-color: #006747;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 1000;
            font-size: 20px;
            padding: 15px;
            width: auto;
            border-radius: 10px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #004d33;
        }

        .form-submit {
            display: flex;
            justify-content: center;
            margin-top: 1px;
        }

        .info-flex {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .info-flex div {
            flex: 1;
            min-width: 250px;
        }

        .error-message {
            color: red;
            font-size: 14px;
            margin-bottom: 20px;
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
    </style>
</head>
<body>
    <form id="editForm" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
        <div class="container">
            <h1>Edit Thesis Information</h1>

            <h2>Thesis Title</h2>
            <input type="text" id="title" name="title" placeholder="Enter Thesis Title" value="<?php echo $title; ?>">
            <div class="error-message"><?php echo $titleErr; ?></div>

            <h2>Author Information</h2>
            <?php for ($i = 0; $i < 4; $i++): ?>
                <label for="a<?php echo $i + 1; ?>">Author <?php echo $i + 1; ?></label>
                <div class="flex-group">
                    <input type="text" id="a<?php echo $i + 1; ?>l" name="a<?php echo $i + 1; ?>l" placeholder="Last Name" value="<?php echo $authorData[$i]['last_name'] ?? ''; ?>">
                    <input type="text" id="a<?php echo $i + 1; ?>f" name="a<?php echo $i + 1; ?>f" placeholder="First Name" value="<?php echo $authorData[$i]['first_name'] ?? ''; ?>">
                    <input type="text" id="a<?php echo $i + 1; ?>m" name="a<?php echo $i + 1; ?>m" placeholder="Middle Name" value="<?php echo $authorData[$i]['middle_name'] ?? ''; ?>">
                </div>
                <div class="error-message"><?php echo ${"author" . ($i + 1) . "Err"}; ?></div>
            <?php endfor; ?>

            <h2>Adviser Information</h2>
            <div class="flex-group">
                <input type="text" id="ad_l" name="ad_l" placeholder="Adviser Last Name" value="<?php echo $adviser_last_name; ?>">
                <input type="text" id="ad_f" name="ad_f" placeholder="Adviser First Name" value="<?php echo $adviser_first_name; ?>">
                <input type="text" id="ad_m" name="ad_m" placeholder="Adviser Middle Name" value="<?php echo $adviser_middle_name; ?>">
            </div>
            <div class="error-message"><?php echo $adviserErr; ?></div>

            <h2>Thesis Information</h2>
            <div class="info-flex">
                <div>
                    <label for="school_year">School Year</label>
                    <input type="number" id="school_year" name="school_year" min="1977" max="2024" value="<?php echo $year; ?>">
                    <div class="error-message"><?php echo $yearErr; ?></div>
                </div>
                <div>
                    <label for="Program">Program</label>
                    <select name="Program" id="Program">
                        <option disabled hidden selected>Select One</option>
                        <option value="Architecture" <?php echo ($program == "Architecture") ? "selected" : ""; ?>>Architecture</option>
                        <option value="Computer Engineering" <?php echo ($program == "Computer Engineering") ? "selected" : ""; ?>>Computer Engineering</option>
                        <option value="Civil Engineering" <?php echo ($program == "Civil Engineering") ? "selected" : ""; ?>>Civil Engineering</option>
                        <option value="Electrical Engineering" <?php echo ($program == "Electrical Engineering") ? "selected" : ""; ?>>Electrical Engineering</option>
                        <option value="Industrial Engineering" <?php echo ($program == "Industrial Engineering") ? "selected" : ""; ?>>Industrial Engineering</option>
                        <option value="Mechanical Engineering" <?php echo ($program == "Mechanical Engineering") ? "selected" : ""; ?>>Mechanical Engineering</option>
                    </select>
                    <div class="error-message"><?php echo $programErr; ?></div>
                </div>
                <div>
                    <label for="submission">Date of Submission</label>
                    <input type="date" id="submission" name="submission" value="<?php echo $submission; ?>">
                    <div class="error-message"><?php echo $submissionErr; ?></div>
                </div>
                <div>
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" value="<?php echo $subject; ?>">
                    <div class="error-message"><?php echo $studyErr; ?></div>
                </div>
            </div>

            <h2>Contact Information</h2>
            <input type="text" id="phone" name="phone" placeholder="Phone Number" value="<?php echo $phone; ?>">
            <div class="error-message"><?php echo $phoneErr; ?></div>

            <input type="email" id="email" name="email" placeholder="Email" value="<?php echo $email; ?>">
            <div class="error-message"><?php echo $emailErr; ?></div>

            <button type="submit">Update Thesis</button>
        </div>
    </form>
</body>
</html>
