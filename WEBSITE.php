<?php
// Database connection code
$serverName = "LAPTOP-9RL09P47\SQLEXPRESS";
$connectionOptions = [
    "Database" => "webapp",
    "Uid" => "",
    "PWD" => "",
];
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn == false)
    die(print_r(sqlsrv_errors(), true));
else echo 'Connection Success';

// Data collection code
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title_name = $_POST['title'];
    $program = $_POST['program'];
    $co_program = $_POST['co-program'];
    $school_year = $_POST['sy'];
    $date_of_submission = $_POST['submission'];
    $subject = $_POST['subject'];

    $author1_lname = $_POST['lname1'];
    $author1_fname = $_POST['fname1'];
    $author1_mname = $_POST['mname1'];
    $author2_lname = $_POST['lname2'];
    $author2_fname = $_POST['fname2'];
    $author2_mname = $_POST['mname2'];
    $author3_lname = $_POST['lname3'];
    $author3_fname = $_POST['fname3'];
    $author3_mname = $_POST['mname3'];
    $author4_lname = $_POST['lname4'];
    $author4_fname = $_POST['fname4'];
    $author4_mname = $_POST['mname4'];

    $adviser_lname = $_POST['adviser_lname'];
    $adviser_fname = $_POST['adviser_fname'];
    $adviser_mname = $_POST['adviser_mname'];

    $coadviser_lname = $_POST['coadviser_lname'];
    $coadviser_fname = $_POST['coadviser_fname'];
    $coadviser_mname = $_POST['coadviser_mname'];

    $phone_number = $_POST['contact'];
    $email = $_POST['email'];

    // Insert title data and retrieve TITLE_ID
    $title_sql = "INSERT INTO TITLE (TITLE_NAME, PROGRAM, CO_PROGRAM, SCHOOL_YEAR, DATE_OF_SUBMISSION, SUBJECTS) VALUES ('$title_name', '$program', '$co_program', '$school_year', '$date_of_submission', '$subject')";
    $title_results = sqlsrv_query($conn, $title_sql);

    if ($title_results) {
        $get_last_id_sql = "SELECT SCOPE_IDENTITY() AS TITLE_ID";
        $last_id_result = sqlsrv_query($conn, $get_last_id_sql);
        if ($last_id_result !== false && sqlsrv_has_rows($last_id_result)) {
            $row = sqlsrv_fetch_array($last_id_result, SQLSRV_FETCH_ASSOC);
            $title_id = $row['TITLE_ID'];

            // Insert additional data
            $author1_sql = "INSERT INTO AUTHOR (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$author1_lname', '$author1_fname', '$author1_mname', '$title_id')";
            $author2_sql = "INSERT INTO AUTHOR (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$author2_lname', '$author2_fname', '$author2_mname', '$title_id')";
            $author3_sql = "INSERT INTO AUTHOR (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$author3_lname', '$author3_fname', '$author3_mname', '$title_id')";
            $author4_sql = "INSERT INTO AUTHOR (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$author4_lname', '$author4_fname', '$author4_mname', '$title_id')";
            $adviser_sql = "INSERT INTO ADVISER (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$adviser_lname', '$adviser_fname', '$adviser_mname', '$title_id')";
            $coadviser_sql = "INSERT INTO CO_ADVISER (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$coadviser_lname', '$coadviser_fname', '$coadviser_mname', '$title_id')";
            $contact_sql = "INSERT INTO CONTACT (PHONE_NUMBER, EMAIL, TITLE_ID) VALUES ('$phone_number', '$email', '$title_id')";

            // Execute queries and check results
            $author1_results = sqlsrv_query($conn, $author1_sql);
            $author2_results = sqlsrv_query($conn, $author2_sql);
            $author3_results = sqlsrv_query($conn, $author3_sql);
            $author4_results = sqlsrv_query($conn, $author4_sql);
            $adviser_results = sqlsrv_query($conn, $adviser_sql);
            $coadviser_results = sqlsrv_query($conn, $coadviser_sql);
            $contact_results = sqlsrv_query($conn, $contact_sql);

            if ($author1_results && $author2_results && $author3_results && $author4_results && $adviser_results && $coadviser_results && $contact_results) {
                echo "Registration Successful";
            } else {
                echo "Error inserting author/adviser/contact data";
            }
        } else {
            echo "Error fetching TITLE_ID";
        }
    } else {
        echo "Error inserting title: " . print_r(sqlsrv_errors(), true);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thesis Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Raleway', sans-serif;
            color: #2E2E2E; /* Dark gray text */
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background-color: #FAF8EF; /* Off-white background */
        }
        main {
            background-image: url('dlsud.png');
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            min-height: 80vh;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            box-sizing: border-box;
        }
        .form-container {
            background-color: rgba(240, 240, 240, 0.6); /* Light gray background with slight transparency */
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
        }
        form {
            display: flex;
            flex-direction: column;
            padding: 0;
            margin: 0;
            width: 100%;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 2rem;
            color: #157537; /* Green text */
            font-weight: bold;
        }
        .flex-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px; /* Add gap between Title, School Year, and Date of Submission */
        }

        .flex-row div {
            flex: 1; /* Make all input containers equal width */
        }
        label {
            font-size: 1rem;
            color: #157537; /* Green for labels */
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="date"], input[type="tel"], select, input[type="number"] {
            width: 100%;
            max-width: 300px; /* Set a fixed width for the input fields */
            padding: 12px;
            margin-top: 5px;
            border: 2px solid #B0B0B0; /* Light gray border */
            border-radius: 8px;
            font-size: 1rem;
            background: #FAF8EF; /* Off-white input background */
            color: #2E2E2E; /* Dark gray text */
            box-sizing: border-box;
        }
        .title-input input {
            width: 100%;
            max-width: 300px; /* Set a fixed width for the title field */
        }
        .subject-input, .sy-input {
            flex: 1; /* Make Subject and School Year fields equal size */
        }
        .submission-input {
            flex: 0.5; /* Smaller space for Date of Submission */
        }
        input[type="text"]:focus, input[type="email"]:focus, input[type="tel"]:focus, select:focus, input[type="number"]:focus {
            border-color: #2dbb5f; /* Green on focus */
            outline: none;
        }
        input[type="submit"] {
            background-color: #157537; /* Green button color */
            color: #ffffff;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }
        
        h4 {
            margin: 10px 0;
            font-weight: bold;
            color: #157537; /* Green */
        }
        .flex-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .author-input {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<main>
    <div class="form-container">
        <form id="thesis_form" action="" method="post">
            <h1>Thesis Submission</h1>

            <!-- Title -->
            <div class="title-input">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" placeholder="Enter your thesis title here..." required>
            </div>

            <!-- Subject of Study, School Year, Date of Submission -->
            <div class="flex-row">
                <div class="subject-input">
                    <label for="subject">Subject of Study</label>
                    <select name="subject" id="subject" required>
                        <option value="" disabled selected>Select subject</option>
                        <option value="Mathematics">Mathematics</option>
                        <option value="Physics">Physics</option>
                        <option value="Chemistry">Chemistry</option>
                        <option value="Computer Science">Computer Science</option>
                    </select>
                </div>
                <div class="sy-input">
                    <label for="sy">School Year</label>
                    <input type="text" name="sy" id="sy" placeholder="e.g., 2024-2025" required>
                </div>
                <div class="submission-input">
                    <label for="submission">Date of Submission</label>
                    <input type="date" name="submission" id="submission" required>
                </div>
            </div>

            <!-- Program and Co-Program -->
            <div class="flex-row">
                <div class="program-input">
                    <label for="program">Program</label>
                    <input type="text" name="program" id="program" placeholder="Enter your program" required>
                </div>
                <div class="co-program-input">
                    <label for="co-program">Co-Program</label>
                    <input type="text" name="co-program" id="co-program" placeholder="Enter co-program" required>
                </div>
            </div>

            <!-- Authors' Information -->
            <div class="authors">
                <h2>Authors</h2>

                <!-- Author 1 -->
                <div class="author-input">
                    <label for="lname1">Author 1 Last Name</label>
                    <input type="text" name="lname1" id="lname1" required>
                    <label for="fname1">Author 1 First Name</label>
                    <input type="text" name="fname1" id="fname1" required>
                    <label for="mname1">Author 1 Middle Name</label>
                    <input type="text" name="mname1" id="mname1" required>
                </div>

                <!-- Author 2 -->
                <div class="author-input">
                    <label for="lname2">Author 2 Last Name</label>
                    <input type="text" name="lname2" id="lname2" required>
                    <label for="fname2">Author 2 First Name</label>
                    <input type="text" name="fname2" id="fname2" required>
                    <label for="mname2">Author 2 Middle Name</label>
                    <input type="text" name="mname2" id="mname2" required>
                </div>

                <!-- Author 3 -->
                <div class="author-input">
                    <label for="lname3">Author 3 Last Name</label>
                    <input type="text" name="lname3" id="lname3" required>
                    <label for="fname3">Author 3 First Name</label>
                    <input type="text" name="fname3" id="fname3" required>
                    <label for="mname3">Author 3 Middle Name</label>
                    <input type="text" name="mname3" id="mname3" required>
                </div>

                <!-- Author 4 -->
                <div class="author-input">
                    <label for="lname4">Author 4 Last Name</label>
                    <input type="text" name="lname4" id="lname4" required>
                    <label for="fname4">Author 4 First Name</label>
                    <input type="text" name="fname4" id="fname4" required>
                    <label for="mname4">Author 4 Middle Name</label>
                    <input type="text" name="mname4" id="mname4" required>
                </div>
            </div>

            <!-- Adviser and Co-Adviser -->
            <div class="adviser">
                <h2>Adviser</h2>
                <label for="adviser">Adviser Name</label>
                <input type="text" name="adviser" id="adviser" required>

                <h4>Co-Adviser</h4>
                <label for="co-adviser">Co-Adviser Name</label>
                <input type="text" name="co-adviser" id="co-adviser">
            </div>

            <!-- Contact Number -->
            <div>
                <label for="contact_number">Contact Number</label>
                <input type="tel" name="contact_number" id="contact_number" pattern="[0-9]{11}" placeholder="Enter 11-digit contact number" required>
            </div>

            <input type="submit" value="Submit">
        </form>
    </div>
</main>

</body>
</html>
