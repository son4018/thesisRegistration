<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
</head>
<style>
    *{
    padding: 0;
    margin: 0;
    box-sizing: border-box;
    font-family: 'poppins', sans-serif;
}
body{
    background: url('dlsud.png');
    background-repeat: no-repeat;
    background-size: contain;
    
}
.form-container{
    position: relative;
    min-height: 100vh;
    z-index: 0;
    padding: 30px;
    justify-content: center;
    display: grid;
    grid-template-rows: 1fr auto 1fr;
    align-items: center;
}
.content{
    flex-basis: 10%;
    padding: 3em 3em;
    background: rgb(42, 129, 64);
    box-shadow: 2px 9px 49px -17px rgba(0,0,0,0.1);
    border-top-left-radius: 10px;
    border-bottom-left-radius: 10px;

}
.form-container h1{
    text-align: center;
    font-size: 2.5rem;
    font-weight: 600;
    color: rgb(0, 0, 0);
}
.form-container .main{
    position:relative;
    display: flex;
    margin: 60px 0;
}
.form-img{
    flex-basis: 50%;
    background: rgb(255, 255, 255);
    background-size: cover;
    padding: 100px;
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
    align-items: center;
    display: grid;
}
.form-img img{
    max-width: 100%;
}
input{
    width: 220px;
    margin-left: 10px;
    border-radius: 10px;
    padding-left: 10px;
    padding-right: 10px;
    height: 40px;
}

.btn{
    margin-left: 20px;
    border-radius: 10px;
    padding-left: 10px;
    padding-right: 10px;
    height: 40px;
}
.btn:hover{
    border-radius: 15px;
}

.login-form form{
    margin: 30px 0;
}
.login-form input{
    outline: none;  
    margin-bottom: 50px;
    font-stretch: 30px;
    color: #999;
    text-align: left;
    padding: 60px 50px;
    width: 100%;
    display: inline-block;
    box-sizing: border-box;
    border: none;
    background: white;
}
.error{
    color: red;
}
.p{
    padding-top: 200px;
    background-color: white;
    align-items:center;
    font-style: italic;
}
</style>
<body>

<?php
// Initialize error variables to avoid undefined variable warnings
$studentnameErr = "";
$mobileErr = "";
$mobilelenErr = "";
$emailErr = "";
$yearlevelErr = "";

function displayError($error){
    if (!empty($error)) {
        echo "<span class='error'>$error . <br>";
    }
}

if(isset($_POST['submit'])){
    // Validate Student Name
    if (empty($_POST['studentname'])){
        $studentnameErr = "Name is required";
    }

    // Validate Mobile Number
    if (empty($_POST['mobilenumber'])){
        $mobileErr = "Mobile number is required";
    }

    // Validate Email
    if (empty($_POST['email'])){
        $emailErr = "Email address is required";
    }

    // Validate Year Level
    if (empty($_POST['yearlevel'])){
        $yearlevelErr = "Year level is required";
    }

    // Check if mobile number is exactly 10 digits
    if (isset($_POST['mobilenumber'])){
        $mobile = $_POST['mobilenumber'];
        if(strlen($mobile) != 10){
            $mobilelenErr = "Mobile number should be 10 digits";
        }
    }
}
?>

    <div class="form-container">
        <div class="container">
            <div class="main">
                <div class="content">
                    <h1>Registration Form</h1>
                    <form id="registration" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                        <label for="studentname">Student Name</label>
                        <input type="text" id="studentname" name="studentname" placeholder="ex. Iverson"><br>
                        <?php displayError($studentnameErr); ?>

                        <label for="email">Email</label><br>
                        <input type="email" name="email" id="email" placeholder="ex. jj@gmail.com"><br>
                        <?php displayError($emailErr); ?>

                        <label for="yearlevel">Year Level</label><br>
                        <input type="number" name="yearlevel" id="yearlevel" placeholder="ex. 4"><br>
                        <?php displayError($yearlevelErr); ?>

                        <label for="mobilenumber">Mobile Number</label><br>
                        <input type="tel" name="mobilenumber" id="mobilenumber" placeholder="ex. 09669369187"><br>
                        <?php displayError($mobileErr); ?>
                        <?php displayError($mobilelenErr); ?>

                        <br>
                        <button type="submit" value="submit" name="submit" class="btn" id="btn">Submit</button>
                        <button type="button" onClick="window.location.reload();" class="btn">Refresh Page</button>
                    </form>
                </div>
                <div class="form-img">
                    <img src="ud.jpg" alt="logo"><br><br>  
                    <div style="text-align">
                    <p>&copy; 2024 All rights reserved.</p>
                    <p> De La Salle University.</p>
                </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</body>

<?php

if (isset($_POST['submit'])){
    if (empty($studentnameErr) && empty($mobileErr) && empty($mobilelenErr) && empty($emailErr) && empty($yearlevelErr)){
        $serverName = "LAPTOP-9RL09P47\SQLEXPRESS"; 
        $connectionOptions = [ 
            "Database" => "webapp", 
            "Uid" => "", 
            "PWD" => "" 
        ]; 
        $conn = sqlsrv_connect($serverName, $connectionOptions); 

        if ($conn == false) {
            die(print_r(sqlsrv_errors(), true)); 
        } else {
            echo 'Connection Success' . "<br/>";
        }

        $studentname = $_POST['studentname'];
        $email = $_POST['email'];
        $year = $_POST['yearlevel'];
        $mobile = $_POST['mobilenumber'];

        $sql = "INSERT INTO STUDENT(STUDENT_NAME, STUDENT_EMAIL, YEAR_LEVEL, MOBILE_NUMBER) 
                VALUES ('$studentname','$email',$year,$mobile)";
        $results = sqlsrv_query($conn, $sql);
        if($results){
            header("Location: successpage.php");
            echo 'Registration Successful';
        } else {
            echo 'Error';
        }
    }
}
?>
