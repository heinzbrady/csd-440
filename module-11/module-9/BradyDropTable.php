<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 8.2 / Module 11.3 Review
Date: 12/20/2026
Description: Drops the baseball player statistics table.
*/

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$success = '';
$error = '';

try {
    $conn = new mysqli("localhost", "student1", "pass", "baseball_01");
    $conn->set_charset("utf8mb4");

    // Remove only the table created for this assignment.
    $sql = "DROP TABLE IF EXISTS baseball_players";

    $conn->query($sql);

    $success = 'Table baseball_players has been removed or does not exist.';

} catch (mysqli_sql_exception $e) {
    $error = 'Database error: ' . $e->getMessage();

} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Drop Baseball Players</title>

        <link rel="stylesheet" href="BradyStyles.css">
    </head>

    <body>
        <main>
            <h1>Drop Baseball Players</h1>

            <p>
                <a href="BradyIndex.php">Return to home</a>
            </p>

            <?php if ($success !== ''): ?>
                <p class="success">
                    <?= htmlspecialchars($success) ?>
                </p>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <p class="error">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>
        </main>
    </body>
</html>