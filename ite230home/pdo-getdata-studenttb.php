<?php
// pdo-getdata-studenttb.php - read and display studenttb

$servername = "localhost";
$dbname     = "ITE230db";
$username   = "ite230user";
$password   = "AItV)aGKb6Q[7Jsd";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sqlquery = "SELECT * FROM studenttb";
    $statement = $conn->prepare($sqlquery);
    $statement->execute();

    $arrayValues = $statement->fetchAll(PDO::FETCH_ASSOC);

    if (!$arrayValues) {
        echo "No rows returned from student table.<br>";
    } else {
        echo "Here is the data from student table:<br><hr>";

        echo "<table width=\"80%\" border=\"2\">\n";
        echo "<tr>\n";
        // table headers from first row keys
        foreach (array_keys($arrayValues[0]) as $key) {
            echo "<th>" . htmlspecialchars($key) . "</th>";
        }
        echo "</tr>\n";

        // table rows
        foreach ($arrayValues as $row) {
            echo "<tr>\n";
            foreach ($row as $val) {
                echo "<td>" . htmlspecialchars($val) . "</td>";
            }
            echo "</tr>\n";
        }

        echo "</table><br><hr>";
    }
}
catch (PDOException $e) {
    echo "Database error (reading): " . htmlspecialchars($e->getMessage()) . "<br>";
}
finally {
    if (isset($conn)) {
        $conn = null;
    }
}
?>