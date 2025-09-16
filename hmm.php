<?php
$serverName = "LAPTOP-9RL09P47\SQLEXPRESS"; 
$connectionOptions = [
    "Database" => "webapp",        
    "Uid" => "",                   
    "PWD" => ""                    
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

$sql = "SELECT TITLE_ID FROM TITLE WHERE TITLE_ID = (SELECT IDENT_CURRENT('TITLE'))";
$results = sqlsrv_query($conn, $sql);

$userid = sqlsrv_fetch_array($results, SQLSRV_FETCH_ASSOC);

if ($userid === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background: url('dlsud.png');
            background-repeat: no-repeat;
            background-size: cover;
        }
        h1 {
            margin-top: 250px;
        }
        .box {
            border-radius: 15px;
            text-align: center;
            margin-left: 35%;
            width: 30%;
            padding-left: 50px;
            padding-right: 50px;
            background: white;
            height: 230px;
        }
        .btn {
            margin-left: 20px;
            border-radius: 10px;
            padding-left: 10px;
            padding-right: 10px;
            height: 40px;
            background: rgb(42, 129, 64);
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: rgb(36, 110, 55);
        }
        h6 {
            text-align: center;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1 align="center">Registration Successful</h1><br><br>
        <h2 align="center">Your TITLE ID is: <span style="color: #00bd65"><?php echo htmlspecialchars($userid['TITLE_ID']); ?></span></h2><br>
        <button onclick="history.back()" class="btn" id="btn"> << Go Back</button><br><br>
        <h5>De La Salle University - Dasmarinas</h5>
    </div>
</body>
</html>
