<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
<?php
if (isset($_POST['submit'])) {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "Collage";

//CREATE CONNECTION
    $conn = new mysqli($servername, $username, $password, $dbname);

//CHECK CONNECTION
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error); //stop the program right here and don't run anything else.
    }


    $Name = $_POST['Name'];
    $Enrollment = $_POST['Enrollment'];
    $Contact = $_POST['Contact'];

    $sql = "INSERT INTO student (Name, Enrollment, Contact) VALUES ('$Name', '$Enrollment', '$Contact')";

    if ($conn->query($sql) === TRUE) {
        echo "<p class='success-message'> NEW RECORD ADDED SUCCESSFULLY. </p>"; 
        echo '<a class= "VIEW-DATA-LINK" href="view.php" target="_blank"> VIEW DATA </a>';
    
    } else {
        echo "<p class='db-error-message'> Error: " . $conn->error . "</p>";
    }
    
    $conn->close();
    }
?>
    </body>
</html>

