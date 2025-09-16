<?php
// Database connection code remains the same
$serverName = "LAPTOP-9RL09P47\SQLEXPRESS";
$connectionOptions = [
    "Database" => "webapp",
    "Uid" => "",
    "PWD" => "",
];
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn==false)
    die(print_r(sqlsrv_errors(),true));
else echo 'Connection Success';

// Data collection code remains the same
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

$adviser_lname = $_POST['adviser_lname'];
$adviser_fname = $_POST['adviser_fname'];
$adviser_mname = $_POST['adviser_mname'];

$coadviser_lname = $_POST['coadviser_lname'];
$coadviser_fname = $_POST['coadviser_fname'];
$coadviser_mname = $_POST['coadviser_mname'];

$phone_number = $_POST['contact'];
$email = $_POST['email'];

// Insert title data and retrieve TITLE_ID
$title_sql = "INSERT INTO TITLE (TITLE_NAME, PROGRAM, CO_PROGRAM, SCHOOL_YEAR, DATE_OF_SUBMISSION, SUBJECTs) VALUES ('$title_name', '$program', '$co_program', '$school_year', '$date_of_submission', '$subject')";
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
        $adviser_sql = "INSERT INTO ADVISER (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$adviser_lname', '$adviser_fname', '$adviser_mname', '$title_id')";
        $coadviser_sql = "INSERT INTO CO_ADVISER (LAST_NAME, FIRST_NAME, MIDDLE_NAME, TITLE_ID) VALUES ('$coadviser_lname', '$coadviser_fname', '$coadviser_mname', '$title_id')";
        $contact_sql = "INSERT INTO CONTACT (PHONE_NUMBER, EMAIL, TITLE_ID) VALUES ('$phone_number', '$email', '$title_id')";

        // Execute queries and check results
        $author1_results = sqlsrv_query($conn, $author1_sql);
        $author2_results = sqlsrv_query($conn, $author2_sql);
        $author3_results = sqlsrv_query($conn, $author3_sql);
        $adviser_results = sqlsrv_query($conn, $adviser_sql);
        $coadviser_results = sqlsrv_query($conn, $coadviser_sql);
        $contact_results = sqlsrv_query($conn, $contact_sql);

        if ($author1_results && $author2_results && $author3_results && $adviser_results && $coadviser_results && $contact_results) {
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
?>
