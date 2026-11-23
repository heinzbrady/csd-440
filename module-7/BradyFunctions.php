
<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 7.2
Date: 11/22/2026
Description: Contains functions used to validate
student registration information.
*/

// Check if a field contains information
function isNotEmpty($value) {
    return is_string($value) && trim($value) !== "";
}

// Check if the email address is valid
function isValidEmail($email) {
    return is_string($email) &&
           filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Check if the age is between 16 and 100
function isValidAge($age) {
    return filter_var($age, FILTER_VALIDATE_INT, [
        "options" => [
            "min_range" => 16,
            "max_range" => 100
        ]
    ]) !== false;
}

// Check if the date of birth is valid
function isValidDate($date) {
    if (!is_string($date)) {
        return false;
    }

    $dob = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

    return $dob !== false &&
           $dob->format('Y-m-d') === $date &&
           $dob <= new DateTimeImmutable('today');
}

// Check if the student type is valid
function isValidStudentType($type) {
    return in_array($type, ["Full-Time", "Part-Time"], true);
}

// Make submitted text safe to display in HTML
function cleanOutput($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>
