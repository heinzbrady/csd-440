<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 9.2 / Module 11.3 Review
Date: 12/20/2026
Description: Provides navigation to all baseball database programs.
*/
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Baseball Player Database</title>

        <link rel="stylesheet" href="BradyStyles.css">
    </head>

    <body>
        <main>
            <h1>Baseball Player Database</h1>

            <p>
                Manage and search high school baseball player statistics.
            </p>

            <!-- Player management navigation. -->
            <h2>Player Management</h2>

            <ul>
                <li>
                    <a href="BradyQuery.php">Search for Players</a>
                </li>

                <li>
                    <a href="BradyForms.php">Add a Player</a>
                </li>

                <li>
                    <a href="BradyQueryTable.php">View All Players</a>
                </li>
            </ul>

            <!-- Database setup and maintenance navigation. -->
            <h2>Database Setup and Maintenance</h2>

            <ul>
                <li>
                    <a href="BradyCreateTable.php">Create Table</a>
                </li>

                <li>
                    <a href="BradyPopulateTable.php">
                        Populate Table with Sample Players
                    </a>
                </li>

                <li>
                    <a
                        href="BradyDropTable.php"
                        onclick="return confirm('Delete the table and all player records?');"
                    >
                        Drop Table
                    </a>
                </li>
            </ul>

            <p class="error">
                <strong>Warning:</strong>
                Dropping the table permanently deletes all player records.
                Populate the sample data only once after creating an empty
                table.
            </p>
        </main>
    </body>
</html>