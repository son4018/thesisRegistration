<?php
$serverName = "LAPTOP-9RL09P47\SQLEXPRESS";
$connectionOptions = [
    "Database" => "webapp",
    "Uid" => "",
    "PWD" => "",
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

$successMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize input data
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

    // Insert title data
    $title_sql = "INSERT INTO TITLE (TITLE_NAME, PROGRAM, CO_PROGRAM, SCHOOL_YEAR, DATE_OF_SUBMISSION, SUBJECTS) VALUES ('$title_name', '$program', '$co_program', '$school_year', '$date_of_submission', '$subject')";
    $title_results = sqlsrv_query($conn, $title_sql);

    if ($title_results) {
        $get_last_id_sql = "SELECT SCOPE_IDENTITY() AS TITLE_ID";
        $last_id_result = sqlsrv_query($conn, $get_last_id_sql);
        if ($last_id_result !== false && sqlsrv_has_rows($last_id_result)) {
            $row = sqlsrv_fetch_array($last_id_result, SQLSRV_FETCH_ASSOC);
            $title_id = $row['TITLE_ID'];

            // Insert author, adviser, co-adviser, and contact data
            $author1_sql = "INSERT INTO AUTHOR (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$author1_lname', '$author1_fname', '$author1_mname', '$title_id')";
            $author2_sql = "INSERT INTO AUTHOR (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$author2_lname', '$author2_fname', '$author2_mname', '$title_id')";
            $author3_sql = "INSERT INTO AUTHOR (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$author3_lname', '$author3_fname', '$author3_mname', '$title_id')";
            $author4_sql = "INSERT INTO AUTHOR (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$author4_lname', '$author4_fname', '$author4_mname', '$title_id')";
            $adviser_sql = "INSERT INTO ADVISER (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$adviser_lname', '$adviser_fname', '$adviser_mname', '$title_id')";
            $coadviser_sql = "INSERT INTO CO_ADVISER (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$coadviser_lname', '$coadviser_fname', '$coadviser_mname', '$title_id')";
            $contact_sql = "INSERT INTO CONTACT (PHONE_NUMBER, EMAIL, TITLE_ID) VALUES ('$phone_number', '$email', '$title_id')";

            $author1_results = sqlsrv_query($conn, $author1_sql);
            $author2_results = sqlsrv_query($conn, $author2_sql);
            $author3_results = sqlsrv_query($conn, $author3_sql);
            $adviser_results = sqlsrv_query($conn, $adviser_sql);
            $coadviser_results = sqlsrv_query($conn, $coadviser_sql);
            $contact_results = sqlsrv_query($conn, $contact_sql);

            if ($author1_results && $author2_results && $author3_results && $adviser_results && $coadviser_results && $contact_results) {
                header("Location: hmm.php");
                exit();
            } else {
                echo "<script>alert('Error inserting author/adviser/contact data');</script>";
            }
        } else {
            echo "<script>alert('Error fetching TITLE_ID');</script>";
        }
    } else {
        echo "<script>alert('Error inserting title: " . print_r(sqlsrv_errors(), true) . "');</script>";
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
            padding: 12px;
            margin-top: 5px;
            border: 2px solid #B0B0B0; /* Light gray border */
            border-radius: 8px;
            font-size: 1rem;
            background: #FAF8EF; /* Off-white input background */
            color: #2E2E2E; /* Dark gray text */
            box-sizing: border-box;
        }
        .title-input {
            margin-bottom: 15px;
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
    </style>
</head>
<body>
    <main>
        <div class="form-container">
            <h1>Thesis Registration</h1>
            <form id="thesisForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="flex-row">
                    <div class="title-input">
                        <label for="title">Title:</label>
                        <input type="text" id="title" name="title">
                        <span id="titleError" class="error"  style="color: red;"></span>
                    </div>
                    <div class="sy-input">
                        <label for="sy">School Year:</label>
                        <input type="text" id="sy" name="sy">
                        <span id="syError" class="error"  style="color: red;"></span>
                    </div>
                    <div class="submission-input">
                        <label for="submission">Date of Submission:</label>
                        <input type="date" id="submission" name="submission">
                        <span id="submissionError" class="error"  style="color: red;"></span>
                    </div>
                </div>
                <div class="subject-input">
                    <label for="subject">Subject:</label>
                    <input type="text" id="subject" name="subject">
                    <span id="subjectError" class="error"  style="color: red;"></span>
                </div>
                <div class="program-input">
                    <label for="program">Program:</label>
                    <input type="text" id="program" name="program">
                    <span id="subjectError" class="error"  style="color: red;"></span>
                </div>
                <div class="co-program-input">
                    <label for="program">Co-Program:</label>
                    <input type="text" id="co-program" name="co-program">
                    <span id="subjectError" class="error"  style="color: red;"></span>
                </div>
                <h4>Authors</h4>
                <div class="flex-container">
                    <div class="author-group">
                        <label for="fname1">Author 1 First Name:</label>
                        <input type="text" id="fname1" name="fname1">
                        <span id="fname1Error" class="error"  style="color: red;"></span>
                        <label for="mname1">Middle Name:</label>
                        <input type="text" id="mname1" name="mname1">
                        <label for="lname1">Last Name:</label>
                        <input type="text" id="lname1" name="lname1">
                        <span id="lname1Error" class="error"  style="color: red;"></span>
                    </div>
                    <div class="author-group">
                        <label for="fname2">Author 2 First Name:</label>
                        <input type="text" id="fname2" name="fname2">
                        <span id="fname2Error" class="error"  style="color: red;"></span>
                        <label for="mname2">Middle Name:</label>
                        <input type="text" id="mname2" name="mname2">
                        <label for="lname2">Last Name:</label>
                        <input type="text" id="lname2" name="lname2">
                        <span id="lname2Error" class="error"  style="color: red;"></span>
                    </div>
                    <div class="author-group">
                        <label for="fname3">Author 3 First Name:</label>
                        <input type="text" id="fname3" name="fname3">
                        <span id="fname3Error" class="error"  style="color: red;"></span>
                        <label for="mname3">Middle Name:</label>
                        <input type="text" id="mname3" name="mname3">
                        <label for="lname3">Last Name:</label>
                        <input type="text" id="lname3" name="lname3">
                        <span id="lname3Error" class="error"  style="color: red;"></span>
                    </div>
                    <div class="author-group">
                        <label for="fname4">Author 4 First Name:</label>
                        <input type="text" id="fname4" name="fname4">
                        <span id="fname4Error" class="error"  style="color: red;"></span>
                        <label for="mname3">Middle Name:</label>
                        <input type="text" id="mname4" name="mname4">
                        <label for="lname4">Last Name:</label>
                        <input type="text" id="lname4" name="lname4">
                        <span id="lname4Error" class="error"  style="color: red;"></span>
                    </div>
                </div>
                <h4>Adviser</h4>
                <div class="flex-container">
                    <div class="author-group">
                        <label for="adviser_fname">First Name:</label>
                        <input type="text" id="adviser_fname" name="adviser_fname">
                        <span id="adviserFnameError" class="error"  style="color: red;"></span>
                        <label for="adviser_mname">Middle Name:</label>
                        <input type="text" id="adviser_mname" name="adviser_mname">
                        <label for="adviser_lname">Last Name:</label>
                        <input type="text" id="adviser_lname" name="adviser_lname">
                        <span id="adviserLnameError" class="error"  style="color: red;"></span>
                    </div>
                </div>
                <h4>Co-Adviser</h4>
                <div class="flex-container">
                    <div class="author-group">
                        <label for="coadviser_fname">First Name:</label>
                        <input type="text" id="coadviser_fname" name="coadviser_fname">
                        <span id="coadviserFnameError" class="error"  style="color: red;"></span>
                        <label for="coadviser_mname">Middle Name:</label>
                        <input type="text" id="coadviser_mname" name="coadviser_mname">
                        <label for="coadviser_lname">Last Name:</label>
                        <input type="text" id="coadviser_lname" name="coadviser_lname">
                        <span id="coadviserLnameError" class="error"  style="color: red;"></span>
                    </div>
                </div>
                <div class="flex-row">
                    <div class="flex-row">
                        <label for="contact">Phone Number:</label>
                        <input type="tel" id="contact" name="contact">
                        <span id="contactError" class="error" style="color: red;">Phone number must be 10 digits.</span>
                    </div>
                    <div class="flex-row">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email">
                        <span id="emailError" class="error"  style="color: red;"></span>
                    </div>
                </div>
                <input type="submit" value="Submit">
            </form>
        </div>
    </main>
    <script>
        document.getElementById("thesisForm").addEventListener("submit", function(event) {
            let valid = true; // Flag to track overall validity

            // Clear all error messages
            const errors = document.querySelectorAll('.error');
            errors.forEach(error => error.style.display = 'none');

            // Validate Title
            const title = document.getElementById("title").value;
            if (!title) {
                document.getElementById("titleError").style.display = 'block';
                valid = false;
            }

            // Validate School Year
            const sy = document.getElementById("sy").value;
            if (!sy) {
                document.getElementById("syError").style.display = 'block';
                valid = false;
            }

            // Validate Date of Submission
            const submission = document.getElementById("submission").value;
            if (!submission) {
                document.getElementById("submissionError").style.display = 'block';
                valid = false;
            }

            // Validate Subject
            const subject = document.getElementById("subject").value;
            if (!subject) {
                document.getElementById("subjectError").style.display = 'block';
                valid = false;
            }
            const subject = document.getElementById("subject").value;
            if (!subject) {
                document.getElementById("programError").style.display = 'block';
                valid = false;
            }
            const subject = document.getElementById("subject").value;
            if (!subject) {
                document.getElementById("coprogramError").style.display = 'block';
                valid = false;
            }

            // Validate Authors
            const author1_lname = document.getElementById("lname1").value;
            const author1_fname = document.getElementById("fname1").value;
            if (!author1_fname) {
                document.getElementById("fname1Error").style.display = 'block';
                valid = false;
            }
            if (!author1_lname) {
                document.getElementById("lname1Error").style.display = 'block';
                valid = false;
            }

            const author2_lname = document.getElementById("lname2").value;
            const author2_fname = document.getElementById("fname2").value;
            if (!author2_fname) {
                document.getElementById("fname2Error").style.display = 'block';
                valid = false;
            }
            if (!author2_lname) {
                document.getElementById("lname2Error").style.display = 'block';
                valid = false;
            }

            const author3_lname = document.getElementById("lname3").value;
            const author3_fname = document.getElementById("fname3").value;
            if (!author3_fname) {
                document.getElementById("fname3Error").style.display = 'block';
                valid = false;
            }
            if (!author3_lname) {
                document.getElementById("lname3Error").style.display = 'block';
                valid = false;
            }

            // Validate Adviser
            const adviser_lname = document.getElementById("adviser_lname").value;
            const adviser_fname = document.getElementById("adviser_fname").value;
            if (!adviser_fname) {
                document.getElementById("adviserFnameError").style.display = 'block';
                valid = false;
            }
            if (!adviser_lname) {
                document.getElementById("adviserLnameError").style.display = 'block';
                valid = false;
            }

            // Validate Co-Adviser
            const coadviser_lname = document.getElementById("coadviser_lname").value;
            const coadviser_fname = document.getElementById("coadviser_fname").value;
            if (!coadviser_fname) {
                document.getElementById("coadviserFnameError").style.display = 'block';
                valid = false;
            }
            if (!coadviser_lname) {
                document.getElementById("coadviserLnameError").style.display = 'block';
                valid = false;
            }

            // Validate Phone Number
            const contact = document.getElementById("contact").value;
            if (contact.length !== 10 || isNaN(contact)) {
                document.getElementById("contactError").style.display = 'block';
                valid = false;
            }

            // Validate Email
            const email = document.getElementById("email").value;
            if (!email) {
                document.getElementById("emailError").style.display = 'block';
                valid = false;
            }

            // Prevent form submission if invalid
            if (!valid) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>
