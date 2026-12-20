<?php
/*
 * Name: Brady Heinz
 * Course: CSD 440
 * Assignment: Module 11.2
 * Description: Provides an interface for generating
 * a PDF report of baseball player database records.
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Baseball Player Database Report</title>

    <link rel="stylesheet" href="BradyStyles.css">
</head>

<body>

    <div class="container">
        <h1>Baseball Player Database Report</h1>

        <p>
            Generate a PDF report containing all baseball
            players and their statistics stored in the database.
        </p>

        <form action="BradyToPDF.php"
              method="get"
              target="_blank">

            <button type="submit">
                Generate PDF Report
            </button>

        </form>
    </div>

</body>
</html>