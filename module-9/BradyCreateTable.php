<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Baseball Players</title>
</head>
<body>
<h1>Create Baseball Players</h1>
<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 8.2
Date: 11/25/2026
Description: Creates the baseball player statistics table.
*/

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli("localhost", "student1", "pass", "baseball_01");
    $conn->set_charset("utf8mb4");
    // Create the player statistics table.
    $sql = "CREATE TABLE IF NOT EXISTS baseball_players (
        player_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        jersey_number INT NOT NULL,
        position VARCHAR(30) NOT NULL,
        home_runs INT NOT NULL,
        batting_average DECIMAL(4,3) NOT NULL
    )";
    $conn->query($sql);
    echo "Table baseball_players is ready.";
} catch (mysqli_sql_exception $e) {
    echo "Database error: " . htmlspecialchars($e->getMessage());
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
</body>
</html>
