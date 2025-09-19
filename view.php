<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="body">
            <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "Collage";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error); //stop the program right here and don't run anything else.
    }
     
    $sql = "SELECT * FROM student";
    $result = $conn->query($sql); //query():- is a function that runs an SQL command like(SELECT,INSERT,UPDATE,DELETE). 
    // query($sql):-contains sql commands.

    if ($result->num_rows > 0) {
        echo "<table class='table-container' border = '1 cellpadding = '5' cellspacing='0'>";
        echo "<tr>
        <th>Name</th>
        <th>Enrollment</th>
        <th>Contact</th>
        </tr>";

        while($row = $result->fetch_assoc()){ 
            echo "<tr><td>".$row['Name']."</td><td>".$row['Enrollment']."</td><td>".$row['Contact']."</td></tr>";
        }
        echo "</table>";
    } else {
        echo "no data found";
    }

    $conn->close();

?>
    </div>
    </body>
</html>