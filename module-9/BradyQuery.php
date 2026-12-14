<?php
/*
Name: Brady Heinz
Course: CSD-440
Assignment: Module 9.2
Date: 12/06/2026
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
$fields = ['first_name' => 'First name', 'last_name' => 'Last name',
    'position' => 'position', 'jersey_number' => 'Jersey number'];
$players = [];
$submitted = isset($_GET['search']);
if ($submitted) {
    if (!isset($fields[$field]) || $search === '') {
        $error = 'Select a search field and enter a search value.';
    } elseif (in_array($field, ['jersey_number']) && !ctype_digit($search)) {
        $error = 'Enter a whole number for this field.';
    } else {
        try {
        $conn = new mysqli("localhost", "student1", "pass", "baseball_01");
        $conn->set_charset("utf8mb4");
            // Only allow known column names; bind all user-entered values.
            if (in_array($field, ['jersey_number'])) {
                $stmt = $conn->prepare("SELECT * FROM baseball_players WHERE $field = ? ORDER BY jersey_number");
                $number = (int) $search;
                $stmt->bind_param('i', $number);
            } else {
                $stmt = $conn->prepare("SELECT * FROM baseball_players WHERE $field LIKE ? ORDER BY jersey_number");
                $pattern = '%' . $search . '%';
                $stmt->bind_param('s', $pattern);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            $players = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        } finally {
            if (isset($conn)) { $conn->close(); }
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
<style>
body { font-family: Arial, sans-serif; background: #f1f3f5; color: #222; margin: 30px; }
main { max-width: 1100px; margin: auto; background: white; padding: 24px; border-radius: 8px; }
h1, h2 { color: #80152d; } a { color: #80152d; } label { display: block; margin-top: 12px; }
input, select, button { padding: 8px; margin: 4px 0 12px; font: inherit; }
button { background: #80152d; color: white; border: 0; cursor: pointer; }
table { border-collapse: collapse; width: 100%; } th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background: #80152d; color: white; } tr:nth-child(even) { background: #f5f5f5; }
.error { color: #a00000; } .success { color: #176b32; } .table-wrap { overflow-x: auto; }
</style>
</head>
<body>
<main>
<h1>Search Baseball Players</h1>
<p><a href="BradyIndex.php">Return to home</a></p>
<form method="get" action="BradyQuery.php">
<label for="field">Search by</label>
<select name="field" id="field">
<?php foreach ($fields as $key => $label): ?>
<option value="<?= escape($key) ?>" <?= $field === $key ? 'selected' : '' ?>><?= escape($label) ?></option>
<?php endforeach; ?>
</select>
<label for="search">Search value</label>
<input id="search" name="search" value="<?= escape($search) ?>" required>
<button type="submit">Search</button>
</form>
<?php if ($error !== ''): ?>
<p class="error"><?= escape($error) ?></p>
<?php elseif ($submitted): ?>
<p>Players found: <?= count($players) ?></p>
<?php if ($players): ?>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>First name</th><th>Last name</th><th>Jersey</th><th>position</th><th>Home runs</th><th>AVG</th></tr></thead><tbody>
<?php foreach ($players as $player): ?>
<tr><td><?= escape($player['player_id']) ?></td><td><?= escape($player['first_name']) ?></td><td><?= escape($player['last_name']) ?></td><td><?= escape($player['jersey_number']) ?></td><td><?= escape($player['position']) ?></td><td><?= escape($player['home_runs']) ?></td><td><?= escape($player['batting_average']) ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php else: ?><p>No matching players found.</p><?php endif; ?>
<?php endif; ?>
</main>
</body>
</html>
