<?php
/** Brady Heinz | CSD 440 | Module 10.2
 * Validates baseball player data and converts it to JSON.
 */
function escapeHtml($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function validatePlayer($input) {
    $errors = [];
    $data = [];
    // Reject missing values and non-scalar form submissions.
    $fields = ['firstName', 'lastName', 'teamName', 'jerseyNumber', 'position',
        'dateOfBirth', 'battingAverage', 'homeRuns', 'battingHand', 'activePlayer'];
    foreach ($fields as $field) {
        $data[$field] = isset($input[$field]) && is_string($input[$field])
            ? trim($input[$field]) : '';
        if ($data[$field] === '') {
            $errors[] = ucfirst(preg_replace('/([A-Z])/', ' $1', $field)) . ' is required.';
        }
    }
    foreach (['firstName', 'lastName', 'teamName'] as $field) {
        if (strlen($data[$field]) > 100) $errors[] = 'Names must not exceed 100 bytes.';
    }
    // Validate numeric ranges before converting strings to JSON numbers.
    foreach (['jerseyNumber' => 99, 'homeRuns' => 10000] as $field => $max) {
        $value = filter_var($data[$field], FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => $max]]);
        if ($value === false) $errors[] = "$field must be a whole number from 0 to $max.";
        else $data[$field] = $value;
    }
    $average = filter_var($data['battingAverage'], FILTER_VALIDATE_FLOAT);
    if ($average === false || !is_finite($average) || $average < 0 || $average > 1) {
        $errors[] = 'Batting average must be between 0 and 1.';
    } else $data['battingAverage'] = $average;
    $date = DateTime::createFromFormat('!Y-m-d', $data['dateOfBirth']);
    if (!$date || $date->format('Y-m-d') !== $data['dateOfBirth'] || $date > new DateTime('today')) {
        $errors[] = 'Enter a valid date of birth that is not in the future.';
    }
    if (!in_array($data['position'], ['Pitcher','Catcher','First Base','Second Base','Third Base','Shortstop','Outfield','Designated Hitter'], true)) $errors[] = 'Select a valid position.';
    if (!in_array($data['battingHand'], ['Right','Left','Switch'], true)) $errors[] = 'Select a valid batting hand.';
    if (!in_array($data['activePlayer'], ['yes','no'], true)) $errors[] = 'Select an active player status.';
    else $data['activePlayer'] = $data['activePlayer'] === 'yes';
    return [$data, $errors];
}

function encodePlayer($data) {
    // An associative array becomes a JSON object with readable indentation.
    return json_encode($data, JSON_PRETTY_PRINT | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
}
