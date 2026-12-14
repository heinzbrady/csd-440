<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Populate Baseball Players</title>
</head>
<body>
<h1>Populate Baseball Players</h1>
<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 8.2
Date: 11/25/2026
Description: Inserts ten fictional baseball player records.
*/

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli("localhost", "student1", "pass", "baseball_01");
    $conn->set_charset("utf8mb4");
    // Insert fictional player records. Populate only an empty table.
    if ($conn->query("SELECT COUNT(*) FROM baseball_players")->fetch_row()[0] > 0) {
        throw new mysqli_sql_exception("Table already contains records; population skipped.");
    }
    $sql = "INSERT INTO baseball_players
        (first_name, last_name, jersey_number, position, home_runs, batting_average)
        VALUES
        ('Jack', 'Wilson', 12, 'Pitcher', 2, 0.275),
        ('Luke', 'Anderson', 7, 'Catcher', 5, 0.310),
        ('Ryan', 'Johnson', 24, 'First Base', 8, 0.350),
        ('Tyler', 'Smith', 4, 'Second Base', 3, 0.295),
        ('Jake', 'Brown', 15, 'Third Base', 6, 0.320),
        ('Cole', 'Davis', 2, 'Shortstop', 4, 0.340),
        ('Drew', 'Miller', 18, 'Left Field', 3, 0.285),
        ('Ben', 'Taylor', 9, 'Center Field', 5, 0.330),
        ('Alex', 'Moore', 21, 'Right Field', 7, 0.305),
        ('Max', 'Clark', 11, 'Pitcher', 1, 0.260)";
    $conn->query($sql);
    echo $conn->affected_rows . " player records inserted successfully.";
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
