<?php
$serverName = "LAPTOP-9RL09P47\SQLEXPRESS";
$connectionOptions = [
    "Database" => "Webapp1",
    "Uid" => "",
    "PWD" => ""
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Fetch the current data based on the last inserted id
$sql = 
  "SELECT 
    T.TITLE_ID,
    T.TITLE_NAME,
    T.PROGRAM,
    T.CO_PROGRAM,
    T.SCHOOL_YEAR,
    T.DATE_OF_SUBMISSION,
    T.SUB,
    STRING_AGG(AU.LAST_NAME + ',' + AU.FIRST_NAME + ',' + AU.MIDDLE_NAME, '; ') AS Authors,
    AD.LAST_NAME AS Adviser_Last_Name,
    AD.FIRST_NAME AS Adviser_First_Name,
    AD.MIDDLE_NAME AS Adviser_Middle_Name,
    CA.LAST_NAME AS Co_Adviser_Last_Name,
    CA.FIRST_NAME AS Co_Adviser_First_Name,
    CA.MIDDLE_NAME AS Co_Adviser_Middle_Name,
    CO.PHONE_NUMBER,
    CO.EMAIL
  FROM TITLE AS T
  INNER JOIN AUTHOR AS AU ON T.TITLE_ID = AU.TITLE_ID
  INNER JOIN ADVISER AS AD ON T.TITLE_ID = AD.TITLE_ID
  INNER JOIN CO_ADVISER AS CA ON T.TITLE_ID = CA.TITLE_ID
  INNER JOIN CONTACT AS CO ON T.TITLE_ID = CO.TITLE_ID
  WHERE T.TITLE_ID = (SELECT IDENT_CURRENT('TITLE'))
  GROUP BY 
    T.TITLE_ID, T.TITLE_NAME, T.PROGRAM, T.CO_PROGRAM, 
    T.SCHOOL_YEAR, T.DATE_OF_SUBMISSION, T.SUB, 
    AD.LAST_NAME, AD.FIRST_NAME, CA.LAST_NAME, 
    CA.FIRST_NAME, CO.PHONE_NUMBER, CO.EMAIL,
    CA.MIDDLE_NAME, AD.MIDDLE_NAME;
  ";
$results = sqlsrv_query($conn, $sql);
$data = sqlsrv_fetch_array($results, SQLSRV_FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

  //authors update sql
  $authors = [
      [
          'lastname' => !empty($_POST['a1lastname']) ? htmlspecialchars($_POST['a1lastname']) : '',
          'firstname' => !empty($_POST['a1firstname']) ? htmlspecialchars($_POST['a1firstname']) : '',
          'middlename' => !empty($_POST['a1middlename']) ? htmlspecialchars($_POST['a1middlename']) : '',
      ],
      [
          'lastname' => !empty($_POST['a2lastname']) ? htmlspecialchars($_POST['a2lastname']) : '',
          'firstname' => !empty($_POST['a2firstname']) ? htmlspecialchars($_POST['a2firstname']) : '',
          'middlename' => !empty($_POST['a2middlename']) ? htmlspecialchars($_POST['a2middlename']) : '',
      ],
      [
          'lastname' => !empty($_POST['a3lastname']) ? htmlspecialchars($_POST['a3lastname']) : '',
          'firstname' => !empty($_POST['a3firstname']) ? htmlspecialchars($_POST['a3firstname']) : '',
          'middlename' => !empty($_POST['a3middlename']) ? htmlspecialchars($_POST['a3middlename']) : '',
      ],
  ];
  $authorIdsQuery = "SELECT AUTHOR_ID FROM AUTHOR WHERE TITLE_ID = (SELECT IDENT_CURRENT('TITLE')) ORDER BY AUTHOR_ID;";
  $authorIdsResult = sqlsrv_query($conn, $authorIdsQuery);
  $authorIds = [];
  while ($row = sqlsrv_fetch_array($authorIdsResult, SQLSRV_FETCH_ASSOC)) {
      $authorIds[] = $row['AUTHOR_ID'];
  }
  
  foreach ($authors as $index => $author) {
      if (empty($author['lastname'])) {
          continue; 
      }
        if (!isset($authorIds[$index])) {
          continue;
      }
      $authorId = $authorIds[$index];
      $updateSql = "UPDATE AUTHOR 
                    SET LAST_NAME = ?, FIRST_NAME = ?, MIDDLE_NAME = ? 
                    WHERE AUTHOR_ID = ?";
      $params = [$author['lastname'], $author['firstname'], $author['middlename'], $authorId];
      $stmt = sqlsrv_query($conn, $updateSql, $params);
      if ($stmt === false) {
          error_log(print_r(sqlsrv_errors(), true));
          die("Error updating author with ID: $authorId");
      }
  }

  $title = isset($_POST['title']) ? $_POST['title'] : '';
  $program = isset($_POST['prog']) ? $_POST['prog'] : '';
  $co_program = isset($_POST['co-prog']) ? $_POST['co-prog'] : '';
  $schoolyear = isset($_POST['schoolyear']) ? $_POST['schoolyear'] : '';
  $dos = isset($_POST['dos']) ? $_POST['dos'] : '';
  $subject = isset($_POST['subject']) ? $_POST['subject'] : '';

  //title update sql
  $update_title = "UPDATE TITLE 
                SET TITLE_NAME = ?, PROGRAM = ?, CO_PROGRAM = ?, SCHOOL_YEAR = ?, DATE_OF_SUBMISSION = ?, SUB = ?  
                WHERE TITLE_ID = (SELECT IDENT_CURRENT('TITLE'))";
  $params_title = array($title, $program, $co_program,$schoolyear, $dos, $subject ); 
  $result_title = sqlsrv_query($conn, $update_title, $params_title);
  
  //error title table
  if ($result_title === false) {
      die(print_r(sqlsrv_errors(), true));
  }

  //adviser update sql
  $adviserlastname = isset($_POST['adviserlastname']) ? $_POST['adviserlastname'] : '';
  $adviserfirstname = isset($_POST['adviserfirstname']) ? $_POST['adviserfirstname'] : '';
  $advisermiddlename = isset($_POST['advisermiddlename']) ? $_POST['advisermiddlename'] : '';
  $update_adviser = "UPDATE ADVISER 
                SET LAST_NAME = ?, FIRST_NAME = ?, MIDDLE_NAME = ?  
                WHERE TITLE_ID = (SELECT IDENT_CURRENT('TITLE'))";
  $params_adviser = array($adviserlastname, $adviserfirstname, $advisermiddlename); 
  $result_adviser = sqlsrv_query($conn, $update_adviser, $params_adviser);
  if ($result_adviser === false) {
      die(print_r(sqlsrv_errors(), true));
  }

  //co-adviser update sql
  $co_adviserlastname = isset($_POST['co-adviserlastname']) ? $_POST['co-adviserlastname'] : '';
  $co_adviserfirstname = isset($_POST['co-adviserfirstname']) ? $_POST['co-adviserfirstname'] : '';
  $co_advisermiddlename = isset($_POST['co-advisermiddlename']) ? $_POST['co-advisermiddlename'] : '';
  $update_co_adviser = "UPDATE CO_ADVISER 
                SET LAST_NAME = ?, FIRST_NAME = ?, MIDDLE_NAME = ?  
                WHERE TITLE_ID = (SELECT IDENT_CURRENT('TITLE'))";
  $params_co_adviser = array($co_adviserlastname, $co_adviserfirstname, $co_advisermiddlename); 
  $result_co_adviser = sqlsrv_query($conn, $update_co_adviser, $params_co_adviser);
  if ($result_co_adviser === false) {
      die(print_r(sqlsrv_errors(), true));
  }

  //contact update sql
  $contact = isset($_POST['contact']) ? $_POST['contact'] : '';
  $email = isset($_POST['email']) ? $_POST['email'] : '';
  $update_contact = "UPDATE CONTACT 
                SET PHONE_NUMBER = ?, EMAIL = ?
                WHERE TITLE_ID = (SELECT IDENT_CURRENT('TITLE'))";
  $params_contact = array($contact, $email); 
  $result_contact = sqlsrv_query($conn, $update_contact, $params_contact);
  if ($result_contact === false) {
      die(print_r(sqlsrv_errors(), true));
  }


  $results = sqlsrv_query($conn, $sql);
  $data = sqlsrv_fetch_array($results, SQLSRV_FETCH_ASSOC);
}
echo "<script>const thesisData = " . json_encode($data) . ";</script>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="../css/navbar.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles2.css">
</head>
<body>
<header>
    <div id="navbar"></div>
</header>
<script>
  fetch("../Components/navbar.html")
    .then(response => response.text())
    .then(data => {
      document.getElementById('navbar').innerHTML = data;
    })
    .catch(error => console.error('Error loading navbar:', error));

  window.onload = function() {
    if (thesisData) {
      // Populate thesis title
      document.getElementById("title").value = thesisData.TITLE_NAME;
      document.getElementById("adviserlastname").value = thesisData.Adviser_Last_Name;
      document.getElementById("adviserfirstname").value = thesisData.Adviser_First_Name;
      document.getElementById("advisermiddlename").value = thesisData.Adviser_Middle_Name || '';
      document.getElementById("co-adviserlastname").value = thesisData.Co_Adviser_Last_Name || '';
      document.getElementById("co-adviserfirstname").value = thesisData.Co_Adviser_First_Name || '';
      document.getElementById("co-advisermiddlename").value = thesisData.Co_Adviser_Middle_Name || '';      
      document.getElementById("schoolyear").value = thesisData.SCHOOL_YEAR || '';
      console.log(thesisData)

      const dos = thesisData.DATE_OF_SUBMISSION.date; 

      const dateParts = dos.split(" ")[0];  
      const date = new Date(dateParts);  

      const day = date.getDate(); 
      const month = (date.getMonth() + 1).toString().padStart(2, '0');
      const year = date.getFullYear(); 

      const formattedDate = `${year}-${month}-${day}`;

      document.getElementById("dos").value = formattedDate;


      document.getElementById("course").value = thesisData.SUB || '';
      document.getElementById("prog").value = thesisData.PROGRAM || '';
      document.getElementById("co-prog").value = thesisData.CO_PROGRAM || '';
      document.getElementById("email").value = thesisData.EMAIL || '';      
      document.getElementById("contact").value = thesisData.PHONE_NUMBER || '';
      
      
      console.log(thesisData);
      const authorsString = thesisData.Authors || '';
      const authorsArray = authorsString.split(';').map(author => author.trim());

      if (authorsArray.length > 0) {
        const author1 = authorsArray[0].split(',').map(name => name.trim());
        document.getElementById("a1lastname").value = author1[0] || '';
        document.getElementById("a1firstname").value = author1[1] || '';
        document.getElementById("a1middlename").value = author1[2] || '';
      }
      if (authorsArray.length > 1) {
        const author2 = authorsArray[1].split(',').map(name => name.trim());
        document.getElementById("a2lastname").value = author2[0] || '';
        document.getElementById("a2firstname").value = author2[1] || '';
        document.getElementById("a2middlename").value = author2[2] || '';
      }
      if (authorsArray.length > 2) {
        const author3 = authorsArray[2].split(',').map(name => name.trim());
        document.getElementById("a3lastname").value = author3[0] || '';
        document.getElementById("a3firstname").value = author3[1] || '';
        document.getElementById("a3middlename").value = author3[2] || '';
      }
    }
  };
</script>
<div class="form-header">
<h1 class="title-header">Thesis Database</h1>
  </div>
  <div class="formform">
  <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post" id="registration" class="form"> 
      <div class="f1">
        <h2>Thesis Title & Members Information</h2>
        <label>Title</label>
        <input type="text" id="title" name="title" placeholder="Title" >
        
        <label>Author 1</label> 
        <input type="text" id="a1lastname" name="a1lastname" placeholder="Last Name" >
        <input type="text" id="a1firstname" name="a1firstname" placeholder="First Name" >
        <input type="text" id="a1middlename" name="a1middlename" placeholder="Middle Name" >
        
    
        <label>Author 2</label> 
        <input type="text" id="a2lastname" name="a2lastname" placeholder="Last Name" >
        <input type="text" id="a2firstname" name="a2firstname" placeholder="First Name" >
        <input type="text" id="a2middlename" name="a2middlename" placeholder="Middle Name" >
    
        
    
        <label>Author 3</label> 
        <input type="text" id="a3lastname" name="a3lastname" placeholder="Last Name" >
        <input type="text" id="a3firstname" name="a3firstname" placeholder="First Name" >
        <input type="text" id="a3middlename" name="a3middlename" placeholder="Middle Name" >
    
        <label>Adviser</label> 
        <input type="text" id="adviserlastname" name="adviserlastname" placeholder="Last Name" >
        <input type="text" id="adviserfirstname" name="adviserfirstname" placeholder="First Name" >
        <input type="text" id="advisermiddlename" name="advisermiddlename" placeholder="Middle Name" >
    
        <label>Co-Adviser</label> 
        <input type="text" id="co-adviserlastname" name="co-adviserlastname" placeholder="Last Name" >
        <input type="text" id="co-adviserfirstname" name="co-adviserfirstname" placeholder="First Name" >
        <input type="text" id="co-advisermiddlename" name="co-advisermiddlename" placeholder="Middle Name" >
        </div>

    <div class="f2">
      <h2>Thesis Submission Details</h2>
      <div class="year-submission-wrapper">
        <div class="school-year">
            <label>School Year</label>
            <input type="text" id="schoolyear" name="schoolyear" placeholder="2024-2025" >
        </div>
        <div class="submission-date">
            <label>Date of Submission</label>
            <input type="date" id="dos" name="dos" min="1900-01-01" max="2100-01-01" >
        </div>
    </div>
    
      <label>Subject of Study</label>
      <select name="subject" id="course" >
      <option value="None">None</option>
        <option value="CPE">Computer Engineering</option>
        <option value="ECE">Electronics Engineering</option>
      </select>
      <div class="program">
        <label>Program</label>
        <select name="prog" id="prog" >
          <option value="CPE">Computer Engineering</option>
          <option value="ECE">Electronics Engineering</option>
          <option value="EE">Electrical Engineering</option>
          <option value="CE">Civil Engineering</option>
          <option value="ME">Mechanical Engineering</option>
          <option value="SE">Sanitary Engineering</option>
          <option value="MMA">Multimedia Arts</option>
          <option value="ARC">Architecture</option>
          <option value="IE">Industrial Engineering</option>
        </select>
  
        <label>Co-Program</label>
        <select name="co-prog" id="co-prog" >
        <option value="NONE">None</option>
          <option value="CPE">Computer Engineering</option>
          <option value="ECE">Electronics Engineering</option>
          <option value="EE">Electrical Engineering</option>
          <option value="CE">Civil Engineering</option>
          <option value="ME">Mechanical Engineering</option>
          <option value="SE">Sanitary Engineering</option>
          <option value="MMA">Multimedia Arts</option>
          <option value="ARC">Architecture</option>
          <option value="IE">Industrial Engineering</option>
        </select>   
      </div>
      <h3>Contact Information</h3>
      <div class="contact-info">
        <div class="email-info">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="a@dlsud.edu.ph" >
        </div>
        <div class="phone-info">
            <label for="contact">Phone No.</label>
            <input type="tel" id="contact" name="contact" placeholder="09012345678" >
        </div>
    </div>
    <div class="buttons">
      <div class="submit-button-container">
      <button type="submit" class="submitButton" name="submit">Submit</button>
      </div>
    </div>
    <p id="ErrorMessage" class="error"></p>
    </div>
  </form>
</body>
</html>
