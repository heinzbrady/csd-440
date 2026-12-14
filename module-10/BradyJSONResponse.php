<?php
/** Brady Heinz | CSD 440 | Module 10.2
 * Processes POST data and displays JSON or validation errors.
 */
require_once __DIR__ . '/BradyJSONFunctions.php';
$errors = [];
$json = '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $errors[] = 'Please submit the baseball player form first.';
} else {
    [$player, $errors] = validatePlayer($_POST);
    if (!$errors) {
        try {
            $json = encodePlayer($player);
        } catch (JsonException $exception) {
            $errors[] = 'The player data could not be encoded as JSON.';
        }
    }
}
if ($errors) http_response_code(400);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Baseball Player JSON Results</title>
    <style>
        body { font: 16px Arial, sans-serif; background: #eef2f5; color: #203047; margin: 0; padding: 24px; }
        main { max-width: 680px; margin: auto; background: white; padding: 28px; border-radius: 10px; }
        pre { background: #17283c; color: #f4f7fb; padding: 20px; border-radius: 6px; overflow: auto; line-height: 1.6; }
        .error { background: #fff1f1; color: #8a2020; padding: 16px; border-radius: 6px; }
        a { color: #173b62; font-weight: bold; }
    </style>
</head>
<body>
<main>
    <h1>Baseball Player JSON Results</h1>
    <?php if ($errors): ?>
        <section class="error">
            <h2>Unable to process player data</h2>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= escapeHtml($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php else: ?>
        <p>Player information was successfully converted to JSON.</p>
        <pre><code><?= escapeHtml($json) ?></code></pre>
    <?php endif; ?>
    <p><a href="BradyJSON.php">Return to player form</a></p>
</main>
</body>
</html>
