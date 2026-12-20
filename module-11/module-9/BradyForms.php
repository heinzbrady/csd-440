<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 9.2 / Module 11.3 Review
Date: 12/20/2026
Description: Validates form input and inserts a new player using MySQLi.
*/

// Escape values before displaying them in HTML.
function escape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$error = '';
$success = '';

// Define the available baseball positions.
$positions = [
    'Pitcher',
    'Catcher',
    'First Base',
    'Second Base',
    'Third Base',
    'Shortstop',
    'Left Field',
    'Center Field',
    'Right Field',
    'Designated Hitter',
    'Utility'
];

// Initialize the form fields.
$values = array_fill_keys([
    'first_name',
    'last_name',
    'jersey_number',
    'position',
    'home_runs',
    'batting_average'
], '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve the submitted form values.
    foreach ($values as $key => $value) {
        $values[$key] = trim($_POST[$key] ?? '');
    }

    $first = $values['first_name'];
    $last = $values['last_name'];
    $position = $values['position'];

    // Validate the numeric form fields.
    $jersey = filter_var(
        $values['jersey_number'],
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 0,
                'max_range' => 99
            ]
        ]
    );

    $runs = filter_var(
        $values['home_runs'],
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 0,
                'max_range' => 2147483647
            ]
        ]
    );

    $average = filter_var(
        $values['batting_average'],
        FILTER_VALIDATE_FLOAT
    );

    // Validate all submitted values before inserting.
    if (
        $first === '' ||
        $last === '' ||
        strlen($first) > 50 ||
        strlen($last) > 50 ||
        !in_array($position, $positions, true) ||
        $jersey === false ||
        $runs === false ||
        $average === false ||
        $average < 0 ||
        $average > 1
    ) {
        $error = 'Please enter valid values in every field.';

    } else {
        try {
            $conn = new mysqli(
                "localhost",
                "student1",
                "pass",
                "baseball_01"
            );

            $conn->set_charset("utf8mb4");

            // The player_id is generated automatically by MySQL.
            $sql = "
                INSERT INTO baseball_players (
                    first_name,
                    last_name,
                    jersey_number,
                    position,
                    home_runs,
                    batting_average
                )
                VALUES (?, ?, ?, ?, ?, ?)
            ";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                'ssisid',
                $first,
                $last,
                $jersey,
                $position,
                $runs,
                $average
            );

            $stmt->execute();
            $stmt->close();

            $success = 'Player added successfully.';

            // Clear the form after a successful insertion.
            $values = array_fill_keys(array_keys($values), '');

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

        <title>Add Baseball Player</title>

        <link rel="stylesheet" href="BradyStyles.css">
    </head>

    <body>
        <main>
            <h1>Add Baseball Player</h1>

            <p>
                <a href="BradyIndex.php">Return to home</a> |
                <a href="BradyQueryTable.php">View all players</a>
            </p>

            <?php if ($error !== ''): ?>
                <p class="error">
                    <?= escape($error) ?>
                </p>
            <?php endif; ?>

            <?php if ($success !== ''): ?>
                <p class="success">
                    <?= escape($success) ?>
                </p>
            <?php endif; ?>

            <form method="post" action="BradyForms.php">

                <label for="first_name">First Name</label>

                <input
                    id="first_name"
                    name="first_name"
                    type="text"
                    maxlength="50"
                    value="<?= escape($values['first_name']) ?>"
                    required
                >

                <label for="last_name">Last Name</label>

                <input
                    id="last_name"
                    name="last_name"
                    type="text"
                    maxlength="50"
                    value="<?= escape($values['last_name']) ?>"
                    required
                >

                <label for="jersey_number">Jersey Number</label>

                <input
                    id="jersey_number"
                    name="jersey_number"
                    type="number"
                    min="0"
                    max="99"
                    value="<?= escape($values['jersey_number']) ?>"
                    required
                >

                <label for="position">Position</label>

                <select id="position" name="position" required>
                    <option value="">Select a position</option>

                    <?php foreach ($positions as $position): ?>
                        <option
                            value="<?= escape($position) ?>"
                            <?= $values['position'] === $position
                                ? 'selected'
                                : '' ?>
                        >
                            <?= escape($position) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="home_runs">Home Runs</label>

                <input
                    id="home_runs"
                    name="home_runs"
                    type="number"
                    min="0"
                    max="2147483647"
                    value="<?= escape($values['home_runs']) ?>"
                    required
                >

                <label for="batting_average">
                    Batting Average (0.000 to 1.000)
                </label>

                <input
                    id="batting_average"
                    name="batting_average"
                    type="number"
                    min="0"
                    max="1"
                    step="0.001"
                    value="<?= escape($values['batting_average']) ?>"
                    required
                >

                <p>
                    <button type="submit">Add Player</button>
                </p>

            </form>
        </main>
    </body>
</html>