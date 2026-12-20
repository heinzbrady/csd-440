<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 9.2 / Module 11.3 Review
Date: 12/20/2026
Description: Searches player records using form input and prepared statements.
*/

// Escape values before displaying them in HTML.
function escape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$error = '';
$search = trim($_GET['search'] ?? '');
$field = $_GET['field'] ?? 'last_name';

// Define the available search fields.
$fields = [
    'first_name' => 'First Name',
    'last_name' => 'Last Name',
    'position' => 'Position',
    'jersey_number' => 'Jersey Number'
];

$players = [];
$submitted = isset($_GET['search']);

if ($submitted) {

    // Validate the selected field and search value.
    if (!isset($fields[$field]) || $search === '') {
        $error = 'Select a search field and enter a search value.';

    } elseif ($field === 'jersey_number' && !ctype_digit($search)) {
        $error = 'Enter a whole number for this field.';

    } else {
        try {
            $conn = new mysqli(
                "localhost",
                "student1",
                "pass",
                "baseball_01"
            );

            $conn->set_charset("utf8mb4");

            // Only allow known column names and bind user-entered values.
            if ($field === 'jersey_number') {

                // Search for an exact jersey number.
                $sql = "
                    SELECT *
                    FROM baseball_players
                    WHERE jersey_number = ?
                    ORDER BY jersey_number
                ";

                $stmt = $conn->prepare($sql);

                $number = (int) $search;

                $stmt->bind_param('i', $number);

            } else {

                // Search text fields for partial matches.
                $sql = "
                    SELECT *
                    FROM baseball_players
                    WHERE $field LIKE ?
                    ORDER BY jersey_number
                ";

                $stmt = $conn->prepare($sql);

                $pattern = '%' . $search . '%';

                $stmt->bind_param('s', $pattern);
            }

            // Execute the search and retrieve matching players.
            $stmt->execute();

            $result = $stmt->get_result();

            $players = $result->fetch_all(MYSQLI_ASSOC);

            $result->free();
            $stmt->close();

        } catch (mysqli_sql_exception $e) {
            $error = 'Database error: ' . $e->getMessage();

        } finally {
            if (isset($conn)) {
                $conn->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Search Baseball Players</title>

        <link rel="stylesheet" href="BradyStyles.css">
    </head>

    <body>
        <main>
            <h1>Search Baseball Players</h1>

            <p>
                <a href="BradyIndex.php">Return to home</a>
            </p>

            <!-- Search form. -->
            <form method="get" action="BradyQuery.php">

                <label for="field">Search By</label>

                <select name="field" id="field">

                    <?php foreach ($fields as $key => $label): ?>
                        <option
                            value="<?= escape($key) ?>"
                            <?= $field === $key ? 'selected' : '' ?>
                        >
                            <?= escape($label) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <label for="search">Search Value</label>

                <input
                    id="search"
                    name="search"
                    type="text"
                    value="<?= escape($search) ?>"
                    required
                >

                <button type="submit">Search</button>

            </form>

            <!-- Display search results or error messages. -->
            <?php if ($error !== ''): ?>

                <p class="error">
                    <?= escape($error) ?>
                </p>

            <?php elseif ($submitted): ?>

                <h2>Search Results</h2>

                <p>
                    Players found: <?= count($players) ?>
                </p>

                <?php if ($players): ?>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Jersey</th>
                                    <th>Position</th>
                                    <th>Home Runs</th>
                                    <th>AVG</th>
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

                    <p>No matching players found.</p>

                <?php endif; ?>

            <?php endif; ?>
        </main>
    </body>
</html>