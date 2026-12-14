<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Drop Baseball Players</title>
</head>
<body>
<h1>Drop Baseball Players</h1>
<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 8.2
Date: 11/25/2026
Description: Drops the baseball player statistics table.
*/

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli("localhost", "student1", "pass", "baseball_01");
    $conn->set_charset("utf8mb4");
    // Remove only the table created for this assignment.
    $conn->query("DROP TABLE IF EXISTS baseball_players");
    echo "Table baseball_players has been removed or does not exist.";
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
