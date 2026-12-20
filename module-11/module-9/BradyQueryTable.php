<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 8.2 / Module 11.3 Review
Date: 12/20/2026
Description: Displays baseball player statistics.
*/

// Escape values before displaying them in HTML.
function escape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$error = '';
$players = [];

try {
    $conn = new mysqli("localhost", "student1", "pass", "baseball_01");
    $conn->set_charset("utf8mb4");

    // Retrieve all players ordered by jersey number.
    $sql = "
        SELECT *
        FROM baseball_players
        ORDER BY jersey_number
    ";

    $result = $conn->query($sql);

    $players = $result->fetch_all(MYSQLI_ASSOC);

    $result->free();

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

        <title>Query Baseball Players</title>

        <link rel="stylesheet" href="BradyStyles.css">
    </head>

    <body>
        <main>
            <h1>Query Baseball Players</h1>

            <p>
                <a href="BradyIndex.php">Return to home</a> |
                <a href="BradyForms.php">Add a player</a>
            </p>

            <?php if ($error !== ''): ?>

                <p class="error">
                    <?= escape($error) ?>
                </p>

            <?php else: ?>

                <p>
                    Total players: <?= count($players) ?>
                </p>

                <?php if ($players): ?>

                    <!-- Display all player statistics. -->
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Jersey Number</th>
                                    <th>Position</th>
                                    <th>Home Runs</th>
                                    <th>Batting Average</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($players as $player): ?>
                                    <tr>
                                        <td>
                                            <?= escape($player['player_id']) ?>
                                        </td>

                                        <td>
                                            <?= escape($player['first_name']) ?>
                                        </td>

                                        <td>
                                            <?= escape($player['last_name']) ?>
                                        </td>

                                        <td>
                                            <?= escape($player['jersey_number']) ?>
                                        </td>

                                        <td>
                                            <?= escape($player['position']) ?>
                                        </td>

                                        <td>
                                            <?= escape($player['home_runs']) ?>
                                        </td>

                                        <td>
                                            <?= escape($player['batting_average']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                <?php else: ?>

                    <p>No player records found.</p>

                <?php endif; ?>

            <?php endif; ?>
        </main>
    </body>
</html>