<?php
$serverName = "LAPTOP-9RL09P47\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "webapp",
    "Uid" => "",
    "PWD" => ""
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
} else {
    echo 'Connection Success<br>';
}

if (isset($_POST['submit'])) {

    $studentname = $_POST['studentname'];
    $email = $_POST['email'];
    $year = $_POST['year'];
    $mobile = $_POST['contact'];

    $Sql = "INSERT INTO STUDENT (STUDENT_NAME, STUDENT_EMAIL, YEAR_LEVEL, MOBILE_NUMBER) 
            VALUES ('$studentname', '$email', '$year', '$mobile')";

    $result = sqlsrv_query($conn, $Sql);
    if ($result) {
        echo 'Registration Successful';
    } else {
        echo 'Error: ' . print_r(sqlsrv_errors(), true);
    }
} else {
    echo "Form was not submitted.";
}
