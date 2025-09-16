<?php
$titleErr = $author1Err = $author2Err = $author3Err = $author4Err = $adviserErr = $programErr = $yearErr = $submissionErr = $studyErr = $phoneErr = $phonelenErr = $emailErr = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Thesis Title
    if (empty($_POST['title'])) {
        $titleErr = "Thesis Title is Required";
    }

    if (empty($_POST['a1l']) || empty($_POST['a1f']) || empty($_POST['a1m'])) {
        $author1Err = "Author 1 is Required";
    }
    
    if (!empty($_POST['a2l']) && (empty($_POST['a2f']) || empty($_POST['a2m']))) {
        $author2Err = "Author 2 details are incomplete";
    }
    
    if (!empty($_POST['a3l']) && (empty($_POST['a3f']) || empty($_POST['a3m']))) {
        $author3Err = "Author 3 details are incomplete";
    }
    
    if (!empty($_POST['a4l']) && (empty($_POST['a4f']) || empty($_POST['a4m']))) {
        $author4Err = "Author 4 details are incomplete";
    }

    // Adviser Information
    if (empty($_POST['ad_l']) || empty($_POST['ad_f']) || empty($_POST['ad_m'])) {
        $adviserErr = "Adviser is Required";
    }

    // Program
    if (empty($_POST['Program'])) {
        $programErr = "Program is Required";
    }

    // Year
    if (empty($_POST['school_year'])) {
        $yearErr = "S.Y is Required";
    }

    // Submission Date
    if (empty($_POST['submission'])) {
        $submissionErr = "Date of Submission is Required";
    }

    // Subject
    if (empty($_POST['subject'])) {
        $studyErr = "Subject of the Study is Required";
    }

    // Phone Validation
    if (empty($_POST['phone'])) {
        $phoneErr = "Phone number is Required";
    }

    if (strlen($_POST['phone'] ?? null) != 12) {
        $phonelenErr = "Phone Number should be 12 digits";
    }

    // Email Validation
    if (empty($_POST['email'])) {
        $emailErr = "Email is Required";
    }
}
?>

<?php
ob_start();
if(isset($_POST['submit'])) {
    if($titleErr=="" && $author1Err=="" && $author2Err=="" && $author3Err=="" && $author4Err=="" && $adviserErr=="" && $programErr=="" && $yearErr=="" && $submissionErr=="" && $studyErr=="" && $phoneErr=="" && $phonelenErr=="" && $emailErr=="") 
        {
            $serverName="LAPTOP-9RL09P47\SQLEXPRESS";
            $connectionOptions=[
                "Database"=>"Webapp1",
                "Uid"=>"",
                "PWD"=>""
            ];

        $conn=sqlsrv_connect($serverName, $connectionOptions);
        if($conn==false)
        die(print_r(sqlsrv_errors(),true));
        else echo 'Connection Success';

        $title=$_POST['title'];
        $program=$_POST['Program'];
        $co_program=$_POST['CO_Program'] ?? null;
        $year=$_POST['school_year'];
        $date=$_POST['submission'];
        $subject=$_POST['subject'] ?? null;

        $a1l=$_POST['a1l'];
        $a1f=$_POST['a1f'];
        $a1m=$_POST['a1m'];
        $a2l=$_POST['a2l'] ?? null;
        $a2f=$_POST['a2f'] ?? null;
        $a2m=$_POST['a2m'] ?? null;
        $a3l=$_POST['a3l'] ?? null;
        $a3f=$_POST['a3f'] ?? null;
        $a3m=$_POST['a3m'] ?? null;
        $a4l=$_POST['a4l'] ?? null;
        $a4f=$_POST['a4f'] ?? null;
        $a4m=$_POST['a4m'] ?? null;

        $ad_l=$_POST['ad_l'];
        $ad_f=$_POST['ad_f'];
        $ad_m=$_POST['ad_m'];
        $cad_l=$_POST['cad_l'] ?? null;
        $cad_f=$_POST['cad_f'] ?? null;
        $cad_m=$_POST['cad_m'] ?? null;

        $phone=$_POST['phone'];
        $email=$_POST['email'];

        $sql_Title="INSERT INTO Title(Title_Name, Program, Co_Program, School_Year, Date_of_Submission, Subject) VALUES ('$title', '$program', '$co_program', '$year', '$date', '$subject')";
        $results_Title=sqlsrv_query($conn, $sql_Title);

        if($results_Title) {
            echo'Title Registration Successful'; 
        }else {
            echo'Title Regisration Failed';
        }

        $sql_get_titleID = "SELECT SCOPE_IDENTITY() AS Title_ID"; 
        $results_get_titleID = sqlsrv_query($conn, $sql_get_titleID);

        if ($results_get_titleID) {
            $titleid_array = sqlsrv_fetch_array($results_get_titleID);
            $titleid = $titleid_array['Title_ID'];}

        $sql_Author="INSERT INTO Author(Last_Name, First_Name, Middle_Name, Title_ID) VALUES ('$a1l', '$a1f', '$a1m', '$titleid'), ('$a2l', '$a2f', '$a2m', '$titleid'), ('$a3l', '$a3f', '$a3m', '$titleid'), ('$a4l', '$a4f', '$a4m', '$titleid')";
        $results_Author=sqlsrv_query($conn, $sql_Author);

        if($results_Author) {
            echo'Author Registration Successful'; 
        }else {
            echo'Author Registration Failed';
        }

        $sql_Adviser="INSERT INTO Adviser(Last_Name, First_Name, Middle_Name, Title_ID) VALUES ('$ad_l', '$ad_f', '$ad_m', '$titleid')";
        $results_Adviser=sqlsrv_query($conn, $sql_Adviser);

        if($results_Adviser) {
            echo'Advisor Registration Successful'; 
        }else {
            echo'Advisor Registration Failed';
        }

        $sql_CO_Adviser="INSERT INTO CO_Adviser(Last_Name, First_Name, Middle_Name, Title_ID) VALUES ('$cad_l', '$cad_f', '$cad_m', '$titleid')";
        $results_COad=sqlsrv_query($conn, $sql_CO_Adviser);

        if($results_COad) {
            echo'Co-Advisor Registration Successful'; 
        }else {
            echo'Co-Advisor Registration Failed';
        }

        $sql_Contact="INSERT INTO Contact(Phone_Number, Email, Title_ID) VALUES ('$phone', '$email', '$titleid')";
        $results_Contact=sqlsrv_query($conn, $sql_Contact);

        if($results_Contact) {
            echo'Contact Registration Successful'; 
        }else {
            echo'Contact Registration Failed';
        }      
        
        if($results_Title && $results_Author && $results_Adviser && $results_COad && $results_Contact) {
            header("Location: thesis_success.php");
            exit();
        } else {
            die(print_r(sqlsrv_errors(),true));
        }
    }
ob_end_flush();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thesis Registration Form</title>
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
    <form id="registration" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
        <div class="container">
            <!-- Go Back Button -->
            <div style="text-align: right; margin-bottom: 20px;">
                <a href="nav.php" style="text-decoration: none; color: #006747; font-size: 18px; font-weight: bold;">&larr; Go Back</a>
            </div>
            <h1>Research Registration</h1>

            <h2>Thesis Title</h2>
            <input type="text" id="title" name="title" placeholder="Enter Thesis Title">
            <div class="error-message"><?php echo $titleErr; ?></div>

            <h2>Author Information</h2>

            <label for="a1">Author 1</label>
            <div class="flex-group">
                <input type="text" id="a1l" name="a1l" placeholder="Last Name">
                <input type="text" id="a1f" name="a1f" placeholder="First Name">
                <input type="text" id="a1m" name="a1m" placeholder="Middle Name">
            </div>
            <div class="error-message"><?php echo $author1Err; ?></div>

            <label for="a2">Author 2</label>
            <div class="flex-group">
                <input type="text" id="a2l" name="a2l" placeholder="Last Name">
                <input type="text" id="a2f" name="a2f" placeholder="First Name">
                <input type="text" id="a2m" name="a2m" placeholder="Middle Name">
            </div>
            <div class="error-message"><?php echo $author2Err; ?></div>

            <label for="a3">Author 3</label>
            <div class="flex-group">
                <input type="text" id="a3l" name="a3l" placeholder="Last Name">
                <input type="text" id="a3f" name="a3f" placeholder="First Name">
                <input type="text" id="a3m" name="a3m" placeholder="Middle Name">
            </div>
            <div class="error-message"><?php echo $author3Err; ?></div>

            <label for="a4">Author 4</label>
            <div class="flex-group">
                <input type="text" id="a4l" name="a4l" placeholder="Last Name">
                <input type="text" id="a4f" name="a4f" placeholder="First Name">
                <input type="text" id="a4m" name="a4m" placeholder="Middle Name">
            </div>
            <div class="error-message"><?php echo $author4Err; ?></div>

            <h2>Thesis Information</h2>
            <div class="info-flex">
                <div>
                    <label for="school_year">School Year</label>
                    <input type="number" id="school_year" name="school_year" min="1977" max="2024">
                    <div class="error-message"><?php echo $yearErr; ?></div>
                </div>
                <div>
                    <label for="Program">Program</label>
                    <select name="Program" id="Program">
                        <option disabled hidden selected>Select One</option>
                        <option value="Architecture">Architecture</option>
                        <option value="Computer Engineering">Computer Engineering</option>
                        <option value="Civil Engineering">Civil Engineering</option>
                        <option value="Electrical Engineering">Electrical Engineering</option>
                        <option value="Industrial Engieering">Industrial Engieering</option>
                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                    </select>
                    <div class="error-message"><?php echo $programErr; ?></div>
                </div>
                <div>
                    <label for="CO_Program">Co-Program</label>
                    <select name="CO_Program" id="CO_Program">
                        <option disabled hidden selected>Select One</option>
                        <option value="Architecture">Architecture</option>
                        <option value="Computer Engineering">Computer Engineering</option>
                        <option value="Civil Engineering">Civil Engineering</option>
                        <option value="Electrical Engineering">Electrical Engineering</option>
                        <option value="Industrial Engieering">Industrial Engieering</option>
                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                        <option value="N/A">N/A</option>
                    </select>
                </div>
                <div>
                    <label for="submission">Date of Submission</label>
                    <input type="date" id="submission" name="submission" min="1977-01-01" max="2024-12-31">
                    <div class="error-message"><?php echo $submissionErr; ?></div>
                </div>
                <div>
                    <label for="subject">Subject of Study</label>
                    <select id="subject" name="subject">
                        <option disabled hidden selected>Select One</option>
                        <option value="Acco">Accounting</option>
                        <option value="Art">Art</option>
                        <option value="Bio">Biology</option>
                        <option value="ComSci">Computer Science</option>
                        <option value="Econ">Economics</option>
                        <option value="Edu">Education</option>
                        <option value="Ece">Electronics Communication Engineering</option>
                        <option value="Cpe">Computer Engineering</option>
                        <option value="N/A">N/A</option>
                    </select>
                    <div class="error-message"><?php echo $studyErr; ?></div>
                </div>
            </div>

            <h2>Adviser Information</h2>
            <label for="adviser">Adviser</label>
            <div class="flex-group">
                <input type="text" id="ad_l" name="ad_l" placeholder="Last Name">
                <input type="text" id="ad_f" name="ad_f" placeholder="First Name">
                <input type="text" id="ad_m" name="ad_m" placeholder="Middle Name">
            </div>
            <div class="error-message"><?php echo $adviserErr; ?></div>

            <label for="co_adviser">Co-Adviser</label>
            <div class="flex-group">
                <input type="text" id="cad_l" name="cad_l" placeholder="Last Name">
                <input type="text" id="cad_f" name="cad_f" placeholder="First Name">
                <input type="text" id="cad_m" name="cad_m" placeholder="Middle Name">
            </div>

            <h2>Contact Information</h2>
            <div class="contact-fields">
                <div class="field">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your contact number">
                    <div class="error-message"><?php echo $phoneErr; ?></div>
                    <div class="error-message"><?php echo $phonelenErr; ?></div>
                    
                </div>
                
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email address">
                    <div class="error-message"><?php echo $emailErr; ?></div>
                </div>
            </div>

            <div class="form-submit">
                <button type="submit" name="submit">Submit Registration</button>
            </div>
        </div>
    </form>

    <div class="footer">
        <p>&copy; <?php echo date('Y'); ?> De La Salle University - Dasmariñas</p>
    </div>

</body>

</html>
