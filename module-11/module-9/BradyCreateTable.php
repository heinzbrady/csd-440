<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 8.2 / Module 11.3 Review
Date: 12/20/2026
Description: Creates the baseball player statistics table.
*/

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$success = '';
$error = '';

try {
    $conn = new mysqli("localhost", "student1", "pass", "baseball_01");
    $conn->set_charset("utf8mb4");

    // Create the player statistics table.
    $sql = "
        CREATE TABLE IF NOT EXISTS baseball_players (
            player_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            jersey_number INT NOT NULL,
            position VARCHAR(30) NOT NULL,
            home_runs INT NOT NULL,
            batting_average DECIMAL(4,3) NOT NULL
        )
    ";

    $conn->query($sql);

    $success = 'Table baseball_players is ready.';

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

        <title>Create Baseball Players</title>

        <link rel="stylesheet" href="BradyStyles.css">
    </head>

    <body>
        <main>
            <h1>Create Baseball Players</h1>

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