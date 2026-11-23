
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Results</title>
</head>
<body>

<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 7.2
Date: 11/22/2026
Description: Validates submitted registration
information and displays the results.
*/

require_once 'BradyFunctions.php';

// Only accept form submissions using POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "<h1>Error</h1>";
    echo "<p>Please submit the registration form.</p>";
    echo '<a href="BradyForm.php">Return to Form</a>';
    exit;
}

// Collect submitted information
$firstName = $_POST["firstName"] ?? "";
$lastName = $_POST["lastName"] ?? "";
$email = $_POST["email"] ?? "";
$age = $_POST["age"] ?? "";
$dob = $_POST["dob"] ?? "";
$studentType = $_POST["studentType"] ?? "";
$terms = $_POST["terms"] ?? "";

$errors = [];

// Validate first name
if (!isNotEmpty($firstName)) {
    $errors[] = "First name is required.";
}

// Validate last name
if (!isNotEmpty($lastName)) {
    $errors[] = "Last name is required.";
}

// Validate email
if (!isValidEmail($email)) {
    $errors[] = "A valid email address is required.";
}

// Validate age
if (!isValidAge($age)) {
    $errors[] = "Age must be between 16 and 100.";
}

// Validate date of birth
if (!isValidDate($dob)) {
    $errors[] = "A valid date of birth is required.";
}

// Validate student type
if (!isValidStudentType($studentType)) {
    $errors[] = "Please select a valid student type.";
}

// Validate terms checkbox
if ($terms !== "Yes") {
    $errors[] = "You must agree to the terms.";
}

// Display errors or successful registration
if (!empty($errors)) {

    echo "<h1>Registration Error</h1>";
    echo "<p>Please correct the following problems:</p>";

    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>" . cleanOutput($error) . "</li>";
    }
    echo "</ul>";

    echo '<a href="BradyForm.php">Return to Form</a>';

} else {

    echo "<h1>Registration Successful!</h1>";
    echo "<p>Your information has been submitted.</p>";

    echo '<table border="1" cellpadding="10">';
    echo "<tr><th>Field</th><th>Information</th></tr>";

    $data = [
        "First Name" => $firstName,
        "Last Name" => $lastName,
        "Email" => $email,
        "Age" => $age,
        "Date of Birth" => $dob,
        "Student Type" => $studentType,
        "Terms Accepted" => $terms
    ];

    foreach ($data as $field => $value) {
        echo "<tr>";
        echo "<td>" . cleanOutput($field) . "</td>";
        echo "<td>" . cleanOutput($value) . "</td>";
        echo "</tr>";
    }

    echo "</table>";

    echo '<br><a href="BradyForm.php">Submit Another Form</a>';
}
?>

</body>
</html>
