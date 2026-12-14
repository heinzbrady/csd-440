<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Query Baseball Players</title>
</head>
<body>
<h1>Query Baseball Players</h1>
<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 8.2
Date: 11/25/2026
Description: Displays baseball player statistics.
*/

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli("localhost", "student1", "pass", "baseball_01");
    $conn->set_charset("utf8mb4");
    // Retrieve all players and display their statistics in an HTML table.
    $result = $conn->query("SELECT * FROM baseball_players ORDER BY jersey_number");
    echo "<p>Total players: " . $result->num_rows . "</p>";
    ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>player_id</th>
            <th>first_name</th>
            <th>last_name</th>
            <th>jersey_number</th>
            <th>position</th>
            <th>home_runs</th>
            <th>batting_average</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars((string) $row['player_id']); ?></td>
            <td><?php echo htmlspecialchars((string) $row['first_name']); ?></td>
            <td><?php echo htmlspecialchars((string) $row['last_name']); ?></td>
            <td><?php echo htmlspecialchars((string) $row['jersey_number']); ?></td>
            <td><?php echo htmlspecialchars((string) $row['position']); ?></td>
            <td><?php echo htmlspecialchars((string) $row['home_runs']); ?></td>
            <td><?php echo htmlspecialchars((string) $row['batting_average']); ?></td>
        </tr>
        <?php } ?>
    </table>
    <?php
    $result->free();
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
