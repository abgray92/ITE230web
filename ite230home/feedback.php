<?php

// feedback.php - validate then include the insert handler (pdo-insert-studenttb.php)

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contactform.html');
    exit;
}

// create local variables from POST
$firstName = isset($_POST['fname']) ? trim($_POST['fname']) : '';
$lastName  = isset($_POST['lname']) ? trim($_POST['lname']) : '';
$email     = isset($_POST['email']) ? trim($_POST['email']) : '';
$message   = isset($_POST['message']) ? trim($_POST['message']) : '';

$fnameErr = '';
$lnameErr = '';

echo "You entered the following information:<br>";
echo "First Name: " . htmlspecialchars($firstName) . "<br>";

// validate using the correctly-named variables
if (!preg_match("/^[a-zA-Z-' ]*$/", $firstName)) {
    $fnameErr = "Only letters and white space allowed";
    echo "First Name Error: " . htmlspecialchars($fnameErr) . "<br>";
}

echo "Last Name: " . htmlspecialchars($lastName) . "<br>";

if (!preg_match("/^[a-zA-Z-' ]*$/", $lastName)) {
    $lnameErr = "Only letters and white space allowed";
    echo "Last Name Error: " . htmlspecialchars($lnameErr) . "<br>";
}

echo "Email: " . htmlspecialchars($email) . "<br>";
echo "Message: " . nl2br(htmlspecialchars($message)) . "<br><br>";

// email check formatting
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Email Error: Invalid email format<br>";
}

// if validation errors, stop and provide a link back
if ($fnameErr || $lnameErr || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo '<br><a href="contactform.html">Go Back to Contact Form</a>';
    exit;
}

// No validation errors: include the insert handler which will perform the insert
include 'pdo-insert-studenttb.php';

echo '<br><a href="contactform.html">Go Back to Contact Form</a>';
?>