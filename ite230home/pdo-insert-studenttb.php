<?php

$firstName = $_POST['fname'];
$lastName = $_POST['lname'];
$email = $_POST['email'];
$message = $_POST['message'];
$fnameErr = " ";
$lnameErr = " ";
echo "You entered the following information:<br>";
    echo "First Name: " . $firstName . "<br>";

        if (!preg_match("/^[a-zA-Z-' ]*$/",$firstname)) {
        $fnameErr = "Only letters and white space allowed";
        echo "First Name Error: " . $fnameErr . "<br>";
        }

    echo "Last Name: " . $lastName . "<br>";

        if (!preg_match("/^[a-zA-Z-' ]*$/",$lastname)) {
        $lnameErr = "Only letters and white space allowed";
        echo "Last Name Error: " . $lnameErr . "<br>";
        }

    //echo "Email: " . $email . "<br>";
    //echo "Message: " . $message . "<br><br>";
    //echo "Thank you for contacting us";
    //echo '<br><a href="contactform.html">Go Back to Contact Form</a>';

$fn = isset($firstName) ? $firstName : (isset($_POST['fname']) ? trim($_POST['fname']) : '');
$ln = isset($lastName) ? $lastName : (isset($_POST['lname']) ? trim($_POST['lname']) : '');
$em = isset($email) ? $email : (isset($_POST['email']) ? trim($_POST['email']) : '');
$ms = isset($message) ? $message : (isset($_POST['message']) ? trim($_POST['message']) : '');

$servername = "localhost";
$dbname     = "ITE230db";
$username   = "ite230user";
$password   = "AItV)aGKb6Q[7Jsd";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Use placeholders and bind values
    $sql = "INSERT INTO studenttb (stuFirstName, stuLastName, stuEmail, stuIssue)
            VALUES (:s_fn, :s_ln, :s_em, :s_issu)";

    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':s_fn', $fn, PDO::PARAM_STR);
    $stmt->bindValue(':s_ln', $ln, PDO::PARAM_STR);
    $stmt->bindValue(':s_em', $em, PDO::PARAM_STR);
    $stmt->bindValue(':s_issu', $ms, PDO::PARAM_STR);

    $stmt->execute();
    $rows = $stmt->rowCount();

    if ($rows) {
        echo "Thank you — your message was saved.<br>";
        echo "New records: " . intval($rows) . " successfully inserted into student table<br><br>";
    } else {
        echo "Insert completed but no rows were affected.<br><br>";
    }

    // Show current table contents
    include 'pdo-getdata-studenttb.php';
}
catch (PDOException $e) {
    echo "Database error: " . htmlspecialchars($e->getMessage()) . "<br>";
}
finally {
    if (isset($conn)) {
        $conn = null;
    }
}
?>