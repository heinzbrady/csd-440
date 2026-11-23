
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration Form</title>
</head>
<body>

<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 7.2
Date: 11/22/2026
Description: Displays a student registration form
that collects seven fields of information.
*/
?>

<h1>Student Registration Form</h1>

<p>Please complete all fields below.</p>

<form action="BradyResponse.php" method="post">

    <label for="firstName">First Name:</label>
    <input type="text" id="firstName" name="firstName" required>
    <br><br>

    <label for="lastName">Last Name:</label>
    <input type="text" id="lastName" name="lastName" required>
    <br><br>

    <label for="email">Email Address:</label>
    <input type="email" id="email" name="email" required>
    <br><br>

    <label for="age">Age:</label>
    <input type="number" id="age" name="age"
           min="16" max="100" required>
    <br><br>

    <label for="dob">Date of Birth:</label>
    <input type="date" id="dob" name="dob" required>
    <br><br>

    <label for="studentType">Student Type:</label>
    <select id="studentType" name="studentType" required>
        <option value="">Select One</option>
        <option value="Full-Time">Full-Time</option>
        <option value="Part-Time">Part-Time</option>
    </select>
    <br><br>

    <input type="checkbox" id="terms" name="terms"
           value="Yes" required>
    <label for="terms">I agree to the terms and conditions</label>
    <br><br>

    <input type="submit" value="Submit Registration">

</form>

</body>
</html>
